<style>
    .acct-cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 16px; margin-bottom: 22px; }
    .acct-card { background: #fff; border-radius: 12px; padding: 18px 20px; box-shadow: 0 1px 3px rgba(16,24,40,.06); position: relative; overflow: hidden; }
    .acct-card::before { content: ""; position: absolute; left: 0; top: 0; bottom: 0; width: 4px; background: var(--brand); }
    .acct-card.due::before { background: var(--brand); }
    .acct-card.overdue::before { background: var(--cancelled); }
    .acct-card.ok::before { background: var(--done); }
    .acct-card.latest::before { background: var(--accent); }
    .acct-card .a-lbl { font-size: 12px; color: var(--muted); font-weight: 500; }
    .acct-card .a-amt { font-size: 24px; font-weight: 700; margin: 4px 0 2px; line-height: 1.2; }
    .acct-card .a-amt small { font-size: 13px; font-weight: 600; color: var(--muted); margin-right: 4px; }
    .acct-card.overdue .a-amt { color: var(--cancelled); }
    .acct-card .a-sub { font-size: 12px; color: var(--muted); }
    .acct-card .a-link { font-size: 12px; font-weight: 600; margin-top: 6px; display: inline-block; }
    .num { text-align: right; white-space: nowrap; font-variant-numeric: tabular-nums; }
    .p-table th.num { text-align: right; }
    .icon-btn { display: inline-flex; align-items: center; gap: 6px; padding: 5px 10px; border-radius: 8px; border: 1px solid var(--line); background: #fff; font-size: 12px; font-weight: 500; color: var(--ink); white-space: nowrap; }
    .icon-btn:hover { border-color: var(--brand); color: var(--brand); opacity: 1; }
    .icon-btn i.fa-file-pdf { color: #dc2626; }
    .overdue-text { color: var(--cancelled); font-weight: 600; }
</style>
