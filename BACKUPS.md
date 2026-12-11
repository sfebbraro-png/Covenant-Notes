# Backups

Every night at about 2:17 a.m. Eastern, the **Nightly backup** GitHub Action
(`.github/workflows/backup.yml`) does the following:

1. Asks the live site for a snapshot of the database at `/backup`. The site
   only answers when the request carries the secret `BACKUP_TOKEN`.
2. Checks that the snapshot is intact and has published posts.
3. Encrypts it with your `BACKUP_PASSPHRASE`, then decrypts it once to prove
   the encrypted file can be opened.
4. Stores the encrypted file on the run's page for **90 days**.

The repository is public, so only the encrypted file is ever stored.
**Without the passphrase, nobody can open a backup, including you.** Keep the
passphrase in your password manager.

If a night's backup fails, GitHub emails you. A failure usually means one of
three things: the site was down, a secret is missing, or the snapshot failed
its checks.

## Run a backup now

GitHub → repository → **Actions** → **Nightly backup** → **Run workflow**.

## Get a backup back

1. GitHub → **Actions** → **Nightly backup**. Open the run for the date you
   want. Under **Artifacts**, download `covenant-blog-YYYY-MM-DD.sqlite.gz.enc`.
   It arrives as a `.zip`.
2. In Terminal, in your Downloads folder:

   ```bash
   cd ~/Downloads
   ```

   ```bash
   unzip covenant-blog-YYYY-MM-DD.sqlite.gz.enc.zip
   ```

   ```bash
   openssl enc -d -aes-256-cbc -pbkdf2 -iter 600000 -md sha256 -in covenant-blog-YYYY-MM-DD.sqlite.gz.enc -out blog.sqlite.gz
   ```

   It asks for the passphrase. Then unpack the file:

   ```bash
   gunzip blog.sqlite.gz
   ```

   You now have `blog.sqlite`, a complete copy of the site's database: posts,
   settings and subscribers. You can open it with any SQLite tool.

## Put a backup back on the live site

This replaces everything on the site with the backup, so anything written
since that night is lost. Ask Claude Code for help with it. The sequence is:

1. Download the newest backup first, to keep a copy of the current state.
2. Decrypt the backup you want, as described above.
3. Copy it onto the Railway volume as `/app/public/data/blog.sqlite`. Remove
   `blog.sqlite-wal` and `blog.sqlite-shm` next to it.
4. Restart the service on Railway, then check the homepage, a post and the
   desk.

## Secrets

| Name | Where | What |
|---|---|---|
| `BACKUP_TOKEN` | Railway variable **and** GitHub secret (same value) | Lets the Action download the snapshot. Any long random string. |
| `BACKUP_PASSPHRASE` | GitHub secret, plus your password manager | Encrypts the backups. |

To change the token, set the new value in both places. To change the
passphrase, update the GitHub secret. Backups made before the change still
need the old passphrase.

Scheduled Actions in a public repository pause after 60 days without any
commits. GitHub emails you before that happens. Click **Enable workflow** on
the Actions tab to start them again.
