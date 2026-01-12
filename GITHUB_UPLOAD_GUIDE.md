# GitHub Upload Guide

This guide will help you upload your Network Fault Reporting System to GitHub.

## Prerequisites

1. **Install Git** (if not already installed)
   - Download from: https://git-scm.com/download/win
   - During installation, choose "Git from the command line and also from 3rd-party software"
   - Complete the installation with default settings

2. **Create a GitHub Account** (if you don't have one)
   - Go to: https://github.com
   - Sign up for a free account

## Step-by-Step Instructions

### Step 1: Verify Git Installation

Open PowerShell or Command Prompt and run:
```bash
git --version
```

If Git is installed, you'll see a version number. If not, install Git first (see Prerequisites).

### Step 2: Configure Git (First Time Only)

Set your name and email (replace with your actual details):
```bash
git config --global user.name "Your Name"
git config --global user.email "your.email@example.com"
```

### Step 3: Navigate to Your Project Directory

```bash
cd C:\xampp\htdocs\network-fault-system
```

### Step 4: Initialize Git Repository

```bash
git init
```

This creates a new Git repository in your project folder.

### Step 5: Add All Files to Git

```bash
git add .
```

This stages all files for commit. The `.gitignore` file will automatically exclude sensitive files like `config/database.php` and `config/email.php`.

### Step 6: Create Your First Commit

```bash
git commit -m "Initial commit: Network Fault Reporting System for GCTU"
```

### Step 7: Create a Repository on GitHub

1. Go to https://github.com and log in
2. Click the **"+"** icon in the top right corner
3. Select **"New repository"**
4. Fill in the details:
   - **Repository name**: `network-fault-system` (or your preferred name)
   - **Description**: "Network Fault Reporting System for GCTU"
   - **Visibility**: Choose **Public** or **Private**
   - **DO NOT** initialize with README, .gitignore, or license (we already have these)
5. Click **"Create repository"**

### Step 8: Connect Local Repository to GitHub

After creating the repository, GitHub will show you commands. Use these:

```bash
git remote add origin https://github.com/YOUR_USERNAME/network-fault-system.git
```

Replace `YOUR_USERNAME` with your actual GitHub username.

### Step 9: Push Your Code to GitHub

```bash
git branch -M main
git push -u origin main
```

You'll be prompted for your GitHub username and password. 
**Note**: If you have 2FA enabled, you'll need to use a Personal Access Token instead of your password.

### Step 10: Verify Upload

Go to your GitHub repository page and refresh. You should see all your files!

## Creating a Personal Access Token (If Needed)

If GitHub asks for a token instead of password:

1. Go to GitHub → Settings → Developer settings → Personal access tokens → Tokens (classic)
2. Click **"Generate new token (classic)"**
3. Give it a name (e.g., "Network Fault System")
4. Select scopes: Check **"repo"** (this gives full repository access)
5. Click **"Generate token"**
6. **Copy the token immediately** (you won't see it again!)
7. Use this token as your password when pushing

## Future Updates

After making changes to your code:

```bash
# Navigate to project directory
cd C:\xampp\htdocs\network-fault-system

# Check what files changed
git status

# Add changed files
git add .

# Commit changes
git commit -m "Description of your changes"

# Push to GitHub
git push
```

## Important Notes

### Security
- ✅ The `.gitignore` file ensures sensitive files (`config/database.php`, `config/email.php`) are NOT uploaded
- ✅ Only the example files (`database.example.php`, `email.example.php`) are uploaded
- ⚠️ **Never commit actual database credentials or API keys to GitHub**

### File Structure
- The `.gitignore` file excludes:
  - Database configuration files
  - Email configuration files
  - Log files
  - Temporary files
  - IDE files
  - Uploaded files

### Setting Up on a New Server

When someone clones your repository:

1. Copy `config/database.example.php` to `config/database.php`
2. Copy `config/email.example.php` to `config/email.php`
3. Update the credentials in these files
4. Import the database from `database/setup.sql`

## Troubleshooting

### "fatal: not a git repository"
- Make sure you're in the project directory
- Run `git init` first

### "Permission denied (publickey)"
- You're using SSH instead of HTTPS
- Use the HTTPS URL: `https://github.com/USERNAME/REPO.git`

### "remote origin already exists"
- Remove it first: `git remote remove origin`
- Then add it again: `git remote add origin https://github.com/USERNAME/REPO.git`

### "Failed to push some refs"
- Pull first: `git pull origin main --allow-unrelated-histories`
- Then push: `git push -u origin main`

## Quick Reference Commands

```bash
# Check status
git status

# Add all files
git add .

# Commit changes
git commit -m "Your commit message"

# Push to GitHub
git push

# Pull latest changes
git pull

# View commit history
git log

# Create a new branch
git checkout -b feature-name

# Switch branches
git checkout main
```

---

**Need Help?** Check GitHub's official documentation: https://docs.github.com/en/get-started
