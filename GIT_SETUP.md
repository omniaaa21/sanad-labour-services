# Pushing the project to a public GitHub repository

This folder is already a Git repository on the branch `main`. Its author email
is `omniaaa9909@gmail.com`, set for this project only. It has no commits and no
remote yet.

**Never put your GitHub password in a command, a file or a chat.**

Run every command in this folder, the one that contains `pubspec.yaml`.

## 1. Check the identity

```
git config user.name "Your Name"
git config user.email "omniaaa9909@gmail.com"
git config user.email
git remote -v
```

The third command must print `omniaaa9909@gmail.com`. The last one must print
nothing. If it shows an old repository, remove it with `git remote remove origin`.

If Git says this is not a repository, run `git init -b main` first.

## 2. Commit

```
git add lib pubspec.yaml .gitignore
git commit -m "Connect Flutter transaction screens to the PHP API"
git add database
git commit -m "Add MySQL schema for transactions"
git add backend docker-compose.yml
git commit -m "Add PHP web service and Docker setup"
git add .
git commit -m "Add setup notes and test screenshots"
```

## 3. Check that no PDF is included

```
git status
git ls-files "*.pdf" "*.PDF" "*.doc" "*.docx"
```

`git status` must say the working tree is clean. The second command must print
**nothing**.

## 4a. Push with GitHub CLI (easiest)

Install it from https://cli.github.com, then:

```
gh auth status
gh auth login --web
gh repo create sanad-labour-services --public --source=. --remote=origin --push
```

If `gh auth status` shows somebody else's account, run `gh auth logout` before
`gh auth login --web`. The sign-in happens in your browser.

## 4b. Or push with a personal access token (PAT)

1. On GitHub, create an empty **Public** repository named
   `sanad-labour-services`. Do not add a README.
2. Open Settings > Developer settings > Personal access tokens > Fine-grained
   tokens. Choose a short expiry, only this repository, and the permission
   **Contents: Read and write**.
3. Run the commands below. When Git asks for a password, paste the **token**.
   Do not put the token in the web address or in a file.

```
git remote add origin https://github.com/YOUR-USERNAME/sanad-labour-services.git
git push -u origin main
```

4. After the push, open the same GitHub page and delete the token.

If Windows uses an old account by itself, open Credential Manager > Windows
Credentials, remove the `git:https://github.com` entry, and push again.

## 5. Check the result

Open `https://github.com/YOUR-USERNAME/sanad-labour-services`. The label next to
the name must say **Public**, and the file list must contain no PDF.

## Before you make it public

- Everyone can see the email in your commits. To hide it, first turn on "Keep my
  email addresses private" in GitHub > Settings > Emails, and use the `noreply`
  address shown there in step 1.
- The names and numbers in the screenshots are made-up test data.
- The passwords in `docker-compose.yml` are for local testing only. Do not use
  them on a real server.
