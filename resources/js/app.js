// Hero "council in session" — the signature element. A scripted deliberation
// plays once, line by line, then holds on the verdict. Respects reduced motion.
const LINES = [
  { who: 'system',     tag: 'motion',            text: 'Should the API cache per-user or per-request?' },
  { who: 'manager',    tag: 'manager · nemotron-3-ultra', text: 'Framing: 40k req/min, auth varies by tenant. I want independent takes before discussion.' },
  { who: 'consultant', tag: 'consultant · deepseek-v4-pro', text: 'Per-request. User-keyed caches leak across permission changes — invalidation is the hard part.' },
  { who: 'consultant', tag: 'consultant · glm-5.2', text: 'Per-user wins on hit rate: 78% of traffic is repeat reads within 60s. Bound it with a 30s TTL.' },
  { who: 'reviewer',   tag: 'reviewer · gpt-oss-120b', text: 'Both miss the tenant tier: enterprise tokens rotate permissions mid-session. TTL alone will serve stale ACLs.' },
  { who: 'manager',    tag: 'manager · verdict',  text: 'Ruling: per-user cache, 30s TTL, keyed on (user, permissions-hash). Worker: implement + add the rotation test the reviewer described.', verdict: true },
];

function playLedger() {
  const body = document.getElementById('ledger-body');
  if (!body) return;
  const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  LINES.forEach((line, i) => {
    const el = document.createElement('div');
    el.className = 'ledger-line' + (line.verdict ? ' verdict' : '');
    el.innerHTML = `<span class="who ${line.who}">${line.tag}</span><p>${line.text}</p>`;
    body.appendChild(el);
    const delay = reduced ? 0 : 900 + i * 1500;
    setTimeout(() => el.classList.add('shown'), delay);
  });
}

document.addEventListener('DOMContentLoaded', playLedger);
