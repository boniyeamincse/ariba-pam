# Development Environment Setup

## 1. Overview
This guide covers the setup of the local development lab to simulate a real-world PAM deployment.
**Topology:**
- **PAM Server**: The core system (Control Plane + Access Plane).
- **Target Systems**: resources we want to manage/protect.

## 2. Infrastructure Requirements

### Virtual Machines (VMs)
We recommend using VirtualBox, VMWare Workstation, or Hyper-V.

| Role | OS | Specs | Network | Notes |
| :--- | :--- | :--- | :--- | :--- |
| **PAM Server** | Ubuntu 22.04 LTS | 2 CPU, 4GB RAM | Bridge/Host-Only | The main dev environment. |
| **Target Linux** | Ubuntu / Debian | 1 CPU, 1GB RAM | Internal Network | Simulates a prod server. Direct SSH blocked from host. |
| **Target Win** | Windows Server 2019/22 | 2 CPU, 4GB RAM | Internal Network | Simulates a windows resource. |

## 3. PAM Server Setup (Manual Steps)

### 3.1 Dependencies
Install the core languages and tools:
```bash
# Update and basic tools
sudo apt update && sudo apt install -y curl git unzip build-essential

# PHP & Laravel (Control Plane)
sudo apt install -y php8.1 php8.1-cli php8.1-fpm php8.1-pgsql php8.1-mbstring php8.1-xml composer

# Go (Access Plane)
wget https://go.dev/dl/go1.21.0.linux-amd64.tar.gz
sudo rm -rf /usr/local/go && sudo tar -C /usr/local -xzf go1.21.0.linux-amd64.tar.gz
export PATH=$PATH:/usr/local/go/bin

# Python (Automation)
sudo apt install -y python3 python3-pip

# Database (PostgreSQL)
sudo apt install -y postgresql postgresql-contrib
```

### 3.2 Network Configuration
Ensure the PAM Server has a static IP or a predictable DHCP lease so you can configure the Targets to trust it.

## 4. Target Server Setup

### 4.1 Linux Target
1.  **Create User**: Create a service account for PAM (e.g., `pam_automation`) or manage root directly.
2.  **SSH Config**:
    - Edit `/etc/ssh/sshd_config`.
    - Set `PasswordAuthentication no`.
    - Set `PubkeyAuthentication yes`.
    - **Firewall**: `sudo ufw allow form <PAM_IP> to any port 22` (Deny all other SSH).

### 4.2 Windows Target
1.  **Enable WinRM** (for PowerShell automation):
    ```powershell
    Enable-PSRemoting -Force
    ```
2.  **Enable RDP**:
    - System Properties -> Remote -> Allow remote connections.
3.  **Firewall**: Restrict RDP (3389) scope to the PAM Server IP only.

## 5. Development Workflow
1.  **Code**: Work on your host machine using VS Code.
2.  **Sync**: Use VS Code Remote-SSH to edit files directly on the PAM VM, or share a folder.
3.  **Run**:
    - Laravel: `php artisan serve --host=0.0.0.0`
    - Go Proxy: `go run main.go`
