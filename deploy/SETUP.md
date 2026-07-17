# kondi.com — deploy (one free-tier box)

Same pattern as waysideads: image built by GitHub Actions → GHCR; the box only
pulls + runs. Push to `main` = deploy.

## 1. Create the box

With EC2-capable AWS credentials: `bash deploy/provision.sh`
(or console: t3.micro, Ubuntu 24.04, ports 22/80/443, Elastic IP, then run the
docker-install lines from provision.sh's user-data by hand).

Point DNS at the Elastic IP: `kondi.com` and `www.kondi.com` A records.

## 2. Prepare the box

```bash
ssh -i ~/.ssh/kondi-com.pem ubuntu@<ip>
mkdir ~/kondi-com-deploy && cd ~/kondi-com-deploy
# copy deploy/docker-compose.yml, deploy/Caddyfile, deploy/.env.example here
cp .env.example .env && nano .env
#   APP_KEY:        php artisan key:generate --show   (run locally)
#   NVIDIA_API_KEY: nvapi-... (build.nvidia.com)
#   ACME_EMAIL:     your email (Let's Encrypt)
```

The GHCR image is public — no registry login needed.

## 3. First run

```bash
docker compose pull && docker compose up -d
```

Caddy issues TLS automatically once DNS resolves. Check: https://kondi.com/health

## 4. Auto-deploy on push

Repo → Settings → Secrets → Actions:
- `DEPLOY_HOST` = the Elastic IP
- `DEPLOY_USER` = `ubuntu`
- `DEPLOY_SSH_KEY` = private key CI can use (generate a fresh pair on the box:
  `ssh-keygen -t ed25519 -f ~/deploy_key -N "" && cat ~/deploy_key.pub >> ~/.ssh/authorized_keys`,
  paste the private key into the secret, then delete it from the box).

From then on, `git push` redeploys.
