#!/usr/bin/env bash
# Provision a Ubuntu VM for PageTurner 1M seed + benchmarks
# Usage: sudo bash provision_vm.sh

set -euo pipefail

# Recommended VM sizes (minimum):
# - 4 vCPU, 16GB RAM, 100GB SSD (for 1M seeding and DB buffer pool)
# - For faster seeding: 8 vCPU, 32GB RAM, NVMe disk

# Update and install essentials
apt update && apt upgrade -y
apt install -y curl wget git unzip build-essential gnupg2 ca-certificates lsb-release

# Install PHP 8.2 + extensions
apt install -y php8.2 php8.2-cli php8.2-fpm php8.2-mbstring php8.2-xml php8.2-curl php8.2-mysql php8.2-redis php8.2-zip

# Composer
curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# MySQL 8 install
DEBIAN_FRONTEND=noninteractive apt install -y mysql-server
# Basic MySQL tuning for large imports (adjust in /etc/mysql/mysql.conf.d/mysqld.cnf):
# innodb_buffer_pool_size = 12G (about 70-80% of RAM)
# innodb_log_file_size = 1G
# innodb_flush_log_at_trx_commit = 2

# Redis
apt install -y redis-server
# configure Redis persistence and separate DBs in /etc/redis/redis.conf

# Meilisearch (standalone)
curl -L https://install.meilisearch.com | sh
sudo mv meilisearch /usr/local/bin/
# run Meilisearch: meilisearch --http-addr 0.0.0.0:7700 &

# Setup swap if low on RAM
if [ $(free -m | awk '/^Mem:/{print $2}') -lt 16000 ]; then
  fallocate -l 8G /swapfile || dd if=/dev/zero of=/swapfile bs=1M count=8192
  chmod 600 /swapfile
  mkswap /swapfile
  swapon /swapfile
  echo '/swapfile none swap sw 0 0' >> /etc/fstab
fi

# Final instructions
cat <<EOF
Provisioning complete. Next steps:
- Tune MySQL config (/etc/mysql/mysql.conf.d/mysqld.cnf) for innodb_buffer_pool_size and log sizes.
- Create database and user, then deploy the app code and run migrations.
- Start Meilisearch and Redis, then run the MassBookSeeder on the VM.
Recommended commands to run on the VM after deployment:

composer install --no-dev --optimize-autoloader
php artisan key:generate
php artisan migrate --force
# set MASS_SEED_TOTAL=1000000 and MASS_SEED_CHUNK=5000 in environment, then:
php artisan db:seed --class=Database\\Seeders\\MassBookSeeder

EOF
