#!/bin/bash
# provision_pam_vm.sh
# Automates the setup of the PAM Development VM (Ubuntu 22.04)

set -e

echo ">>> Starting PAM VM Provisioning..."

# 1. System Update
echo ">>> Updating System..."
sudo apt-get update -y
sudo apt-get upgrade -y

# 2. Install Common Tools
echo ">>> Installing Common Tools..."
sudo apt-get install -y curl git unzip build-essential software-properties-common

# 3. Install PHP 8.2 (Laravel Requirement)
echo ">>> Installing PHP..."
sudo add-apt-repository ppa:ondrej/php -y
sudo apt-get update -y
sudo apt-get install -y php8.2 php8.2-cli php8.2-fpm php8.2-pgsql php8.2-mbstring php8.2-xml php8.2-curl php8.2-zip

# 4. Install Composer
echo ">>> Installing Composer..."
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# 5. Install Go (Golang)
echo ">>> Installing Go..."
GO_VER="1.21.6"
wget https://go.dev/dl/go${GO_VER}.linux-amd64.tar.gz
sudo rm -rf /usr/local/go && sudo tar -C /usr/local -xzf go${GO_VER}.linux-amd64.tar.gz
echo 'export PATH=$PATH:/usr/local/go/bin' >> ~/.bashrc
export PATH=$PATH:/usr/local/go/bin

# 6. Install Docker (Optional, for containers)
echo ">>> Installing Docker..."
sudo apt-get install -y docker.io
sudo usermod -aG docker $USER

# 7. Install PostgreSQL
echo ">>> Installing PostgreSQL..."
sudo apt-get install -y postgresql postgresql-contrib

echo ">>> Provisioning Complete! Please restart your shell or log out/in."
go version
php -v
composer -V
