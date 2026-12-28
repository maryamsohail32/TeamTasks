# Local setup checklist

Use this checklist when setting TeamTasks up on a new machine. It complements the README rather than replacing it.

- [ ] Install the PHP, Composer, Node, and database versions required by the project files.
- [ ] Copy the example environment file to `.env` and set local database values.
- [ ] Generate an application key; never commit a real `.env` file.
- [ ] Install PHP and frontend dependencies.
- [ ] Run migrations against a local or disposable database first.
- [ ] Seed only if you want demo data, and note that seeded accounts are for local use.
- [ ] Build frontend assets or start the frontend dev server.
- [ ] Start the Laravel dev server and check login, project creation, task assignment, and status updates.

If a step fails, record the exact command and error before changing configuration, so the fix can be documented accurately.
