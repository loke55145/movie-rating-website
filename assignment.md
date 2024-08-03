# Server-Side Assignment

## 1\. Merging Changes to the Main Branch

When you want to merge a change into the main branch of our project, follow these steps:

1. **Synchronize with Main:**
   Make sure your local main branch is up-to-date by pulling the latest changes from the remote repository:
   `git checkout main`
   `git pull origin main`
2. **Create a Branch:**
   Create a new branch with a descriptive name following the format: `your-name-your-change-in-short`. For example:
   `git checkout -b tew-add-guideline-in-md`
3. **Make Your Changes:**
   Implement your changes, whether it’s code, documentation, or any other updates.
   Commit your changes with a clear message:
   `git add .`
   `git commit -m "Add guidelines to the Markdown file"`
4. **Publish Your Branch:**
   Push your branch to the remote repository:
   `git push origin tew-add-guideline-in-md`
5. **Create a Pull Request:**
   - Go to GitHub and create a new pull request (PR) from your branch to the main branch.
   - Add reviewers to ensure thorough code review and add assignees as yourself.
6. **After Merging:**
   Once your PR is approved and merged, don\`t use/delete your branch locally and remotely:
   `git checkout main`
   `git branch -d tew-add-guideline-in-md`
   `git push origin --delete tew-add-guideline-in-md`

## 2\. Assignment UI

Please add an image related to the assignment UI. You can embed it in the Markdown file using the following syntax:

`!Image Alt Text`

## 3\. Task Assignment

Movie: Loke Ying Yu

User: Wan Kean Hwa

Rating and Review: Ng Pei Qin

Discussion and Feedback: Tew Chia Li
