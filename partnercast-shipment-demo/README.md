# Shipment Tracker demo

A presenter-operated PartnerCast demo. The first visit records order 1042 as packed on the server. The button appends its dispatch time. Refreshing the page or restarting Apache retains both events in `data/1042.json`.

## Preview on Windows

From this folder with PHP 8 installed:

```powershell
php -S 127.0.0.1:8042 -t public
```

Open http://127.0.0.1:8042/. Stop the preview with Ctrl+C.

## Run on the presenter VM

Use an Apache server configured to execute PHP 8 via PHP-FPM. Copy the demo folder to `/var/www/relay`. Expose only its `public` directory. On a RHEL-family system with the default PHP-FPM pool running as apache, create `/etc/httpd/conf.d/relay.conf` with:

```apache
Alias /shipment/ "/var/www/relay/public/"
<Directory "/var/www/relay/public">
    DirectoryIndex index.php
    Options -Indexes
    AllowOverride None
    Require all granted
</Directory>
```

On the VM, prepare the private data directory and enable persistence across reboot:

```bash
sudo install -d -o apache -g apache -m 0750 /var/www/relay/data
sudo semanage fcontext -a -t httpd_sys_rw_content_t '/var/www/relay/data(/.*)?'
sudo restorecon -Rv /var/www/relay
sudo apachectl configtest && sudo systemctl enable --now php-fpm httpd
sudo systemctl reload httpd
```

The SELinux command uses `semanage` from `policycoreutils-python-utils`. In OCI, restrict incoming HTTP to your laptop's public IP (/32) in both the network security group and subnet security lists. Open http://YOUR-VM/shipment/.

## Present

1. Before migration, open the shipment on RHEL to create the Packed record. Show its timestamp and the URL. Leave it packed.
2. After migration and reboot, show the OS identity with `cat /etc/os-release`. Open the same URL and point to the original timestamp.
3. Click **Mark as dispatched**, then refresh. Both events remain visible. All times are UTC.

For another rehearsal, enter an item and click **New shipment**. Each order has a unique number, a bookmarkable URL and a separate history in `data/<order>.json`. Use **Open shipment** to revisit earlier orders. Upgrading the two public files preserves existing records.
