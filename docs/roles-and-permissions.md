# Roles and permissions

TeamTasks describes three roles in the README: Admin, Manager, and Member. This note records the intended boundary between them so future changes can be checked against it.

- Admin: manages users and has full access.
- Manager: creates projects and assigns tasks.
- Member: views assigned work and updates task status.

When adding a feature, check:

1. Which roles may view the data?
2. Which roles may create, edit, or delete it?
3. Is the check enforced on the server, not only hidden in the interface?
4. Does a member see only work they are allowed to see?

Update this file in the same change whenever a role boundary changes.

## Denied-access scenarios to verify

- A Member opening another member's task URL directly is refused by the server, not just missing a link to it.
- A Member submitting a status change for a task assigned to someone else is rejected and the task is unchanged.
- A Manager cannot promote their own account or manage users; only an Admin can.
- After a role is downgraded, previously open pages no longer grant the old role's actions on submit.
