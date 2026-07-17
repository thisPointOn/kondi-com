#!/usr/bin/env bash
# Provision the kondi.com box on AWS free tier (t3.micro, Ubuntu 24.04).
# Needs credentials that can do EC2 (the wayside S3 backup key CANNOT).
# Usage: bash deploy/provision.sh
set -euo pipefail

REGION=${REGION:-us-east-1}
NAME=kondi-com

echo "== AMI (Ubuntu 24.04 LTS amd64)"
AMI=$(aws ssm get-parameter --region "$REGION" \
  --name /aws/service/canonical/ubuntu/server/24.04/stable/current/amd64/hvm/ebs-gp3/ami-id \
  --query 'Parameter.Value' --output text)
echo "   $AMI"

echo "== Security group (22/80/443)"
VPC=$(aws ec2 describe-vpcs --region "$REGION" --query 'Vpcs[?IsDefault==`true`].VpcId' --output text)
SG=$(aws ec2 create-security-group --region "$REGION" --vpc-id "$VPC" \
  --group-name "$NAME" --description "kondi.com web box" --query GroupId --output text)
for p in 22 80 443; do
  aws ec2 authorize-security-group-ingress --region "$REGION" --group-id "$SG" \
    --protocol tcp --port "$p" --cidr 0.0.0.0/0 > /dev/null
done
echo "   $SG"

echo "== Key pair -> ~/.ssh/${NAME}.pem"
aws ec2 create-key-pair --region "$REGION" --key-name "$NAME" \
  --query 'KeyMaterial' --output text > ~/.ssh/${NAME}.pem
chmod 600 ~/.ssh/${NAME}.pem

echo "== Launch t3.micro (free tier)"
IID=$(aws ec2 run-instances --region "$REGION" \
  --image-id "$AMI" --instance-type t3.micro \
  --key-name "$NAME" --security-group-ids "$SG" \
  --block-device-mappings 'DeviceName=/dev/sda1,Ebs={VolumeSize=16,VolumeType=gp3}' \
  --user-data '#!/bin/bash
curl -fsSL https://get.docker.com | sh
usermod -aG docker ubuntu
fallocate -l 2G /swapfile && chmod 600 /swapfile && mkswap /swapfile && swapon /swapfile
echo "/swapfile none swap sw 0 0" >> /etc/fstab' \
  --tag-specifications "ResourceType=instance,Tags=[{Key=Name,Value=$NAME}]" \
  --query 'Instances[0].InstanceId' --output text)
echo "   $IID"
aws ec2 wait instance-running --region "$REGION" --instance-ids "$IID"

echo "== Elastic IP"
ALLOC=$(aws ec2 allocate-address --region "$REGION" --query AllocationId --output text)
aws ec2 associate-address --region "$REGION" --instance-id "$IID" --allocation-id "$ALLOC" > /dev/null
IP=$(aws ec2 describe-addresses --region "$REGION" --allocation-ids "$ALLOC" --query 'Addresses[0].PublicIp' --output text)

echo
echo "DONE. Box: $IP  (ssh -i ~/.ssh/${NAME}.pem ubuntu@$IP)"
echo "Next: point kondi.com + www.kondi.com A records at $IP, then follow deploy/SETUP.md step 2."
