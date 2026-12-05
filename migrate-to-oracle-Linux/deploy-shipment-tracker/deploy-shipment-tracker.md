# Deploy Shipment Tracker on RHEL

## Introduction

The VM you built in Lab 1 is a working RHEL 9.8 system. In this lab, you will use its existing Apache service to deploy Shipment Tracker at `/shipment/` and record the Packed timestamp for order 1042. You can pause here with a working app on RHEL. If you continue on the migration path, you will check that this event survives and record the dispatch on Oracle Linux in Lab 5.

### Objectives

- Download and deploy the Shipment Tracker ZIP on the Lab 1 VM.
- Serve the PHP application through Apache and store its records outside the web root.
- Record order 1042's Packed timestamp and verify the original Apache workload and the RHEL release.

Estimated Time: 30 minutes

### Prerequisites

- Complete Lab 1 and keep the same VM, public IP, and SSH key. Connect as `cloud-user` with sudo access.
- Use the prepared RHEL image. Task 1 checks for PHP, PHP-FPM, `unzip`, and the SELinux utilities and shows how to install them if the image is missing any.

## Task 1: Check RHEL and download the ZIP

1. In the VM's SSH session, check the OS, the original application, and the required packages:

    ```bash
    <copy>
    cat /etc/os-release
    systemctl is-active httpd
    curl --fail --silent --show-error http://127.0.0.1/ | grep -F MIGRATION_WORKLOAD_OK
    rpm -q php php-fpm php-cli php-common unzip policycoreutils-python-utils
    </copy>
    ```

    Expect `ID="rhel"`, `VERSION_ID="9.8"`, Apache `active`, and `MIGRATION_WORKLOAD_OK`. If all six packages are installed, continue to the ZIP download. Keep the VM unregistered.

    If a package is missing and the instructor supplied a complete set of signed RHEL 9 RPMs and their dependencies, copy the files to `~/shipment-rpms/` on the VM and install them:

    ```bash
    <copy>
    sudo dnf --disablerepo='*' --setopt=localpkg_gpgcheck=1 install "$HOME"/shipment-rpms/*.rpm
    </copy>
    ```

    If you do not have that bundle, use the following optional procedure to install the missing packages from Oracle's public repositories. This installs Oracle Linux builds of the missing packages on the same RHEL 9.8 VM. Use the same SSH session throughout, because the preview and install share shell variables. [Oracle repository setup for RHEL 9](https://yum.oracle.com/getting-started.html)

    Download the Oracle Linux 9 signing key and display its fingerprints:

    ```bash
    <copy>
    curl --fail --silent --show-error --location \
      --output "$HOME/RPM-GPG-KEY-oracle-ol9" \
      https://yum.oracle.com/RPM-GPG-KEY-oracle-ol9 &&
      gpg --show-keys --with-fingerprint "$HOME/RPM-GPG-KEY-oracle-ol9"
    </copy>
    ```

    Compare the release fingerprint `3E6D 826D 3FBA B389 C2F3 8E34 BC4D 06A0 8D8B 756F` and backup fingerprint `9822 3175 9C74 6706 5D0C E9B2 A7DD 0708 8B4E FBE6` with Oracle's published values. If either fingerprint differs, stop. When both match, save and import the key. [Oracle's published signing-key fingerprints](https://yum.oracle.com/faq.html)

    ```bash
    <copy>
    sudo install -m 0644 "$HOME/RPM-GPG-KEY-oracle-ol9" \
      /etc/pki/rpm-gpg/RPM-GPG-KEY-oracle-ol9 &&
      sudo rpm --import /etc/pki/rpm-gpg/RPM-GPG-KEY-oracle-ol9
    </copy>
    ```

    Build the list of missing packages and preview the transaction. These options use Oracle Linux 9.8 BaseOS and Oracle Linux 9 AppStream only for the DNF commands that specify them, with package signature checks enabled:

    ```bash
    <copy>
    shipment_packages=()
    for package in php php-fpm php-cli php-common unzip policycoreutils-python-utils; do
      if ! rpm -q --quiet "$package"; then
        shipment_packages+=("$package")
      fi
    done
    shipment_repos=(
      --repofrompath=ol98-baseos,https://yum.oracle.com/repo/OracleLinux/OL9/8/baseos/base/x86_64/
      --repofrompath=ol9-appstream,https://yum.oracle.com/repo/OracleLinux/OL9/appstream/x86_64/
      --repo=ol98-baseos --repo=ol9-appstream
      --setopt=ol98-baseos.gpgcheck=1
      --setopt=ol9-appstream.gpgcheck=1
    )
    test "${#shipment_packages[@]}" -gt 0 &&
      sudo dnf --assumeno "${shipment_repos[@]}" install "${shipment_packages[@]}"
    </copy>
    ```

    Expect `Operation aborted` after the transaction summary. If the summary lists only new packages, run the install command and review the summary again before entering `y`. If DNF proposes upgrading, removing, or replacing any installed packages, cancel and ask the instructor for the signed RHEL RPM set. The number and versions of newly installed packages can vary.

    ```bash
    <copy>
    test "${#shipment_packages[@]}" -gt 0 &&
      sudo dnf "${shipment_repos[@]}" install "${shipment_packages[@]}"
    </copy>
    ```

    After either installation method, repeat the OS and package checks below. Before continuing, confirm `ID="rhel"`, `VERSION_ID="9.8"`, and an installed version for each of the six packages.

    ```bash
    <copy>
    grep -E '^(ID|VERSION_ID)=' /etc/os-release
    rpm -q php php-fpm php-cli php-common unzip policycoreutils-python-utils
    </copy>
    ```

1. In the same **VM SSH session**, verify the Shipment Tracker ZIP. If `~/shipment-tracker.zip` already exists, go directly to the checksum command below. Otherwise, download it using the OCI Object Storage pre-authenticated request (PAR) URL.

    ```bash
    <copy>
    curl --fail --location --silent --show-error \
      --output "$HOME/shipment-tracker.zip" \
      'https://c4u02.objectstorage.us-ashburn-1.oci.customer-oci.com/p/9DEArLjsgbKXuJgQtSG95E8hMXRFtxgHR8jiHbqz4HgyVYXVnSo0SC_s-zq5CJA3/n/c4u02/b/hosted-files/o/shipment-tracker.zip'
    </copy>
    ```

    Check that the ZIP matches the workshop copy, then test the archive:

    ```bash
    <copy>
    printf '%s  %s\n' 'bbb7f81e9d7f6ada6afe624504b54a11322746567713fce5ef304b05d5ac2d06' "$HOME/shipment-tracker.zip" |
      sha256sum --check - && unzip -t "$HOME/shipment-tracker.zip"
    </copy>
    ```

    Continue to Task 2 when the checksum reports `OK` and the archive test reports no errors. If either check fails, run the download command above and repeat both checks. If the fresh download also fails verification, contact the workshop instructor before extracting it.

## Task 2: Install the application and configure Apache

1. In the same VM SSH session, unpack the ZIP in a temporary directory and check the PHP syntax:

    ```bash
    <copy>
    stage=$(mktemp -d)
    unzip "$HOME/shipment-tracker.zip" -d "$stage"
    php -l "$stage/public/index.php"
    </copy>
    ```

    Expect `No syntax errors detected`. Keep this SSH session open for the remaining commands in this task because they use `stage`.

1. Install the public files and give the Apache PHP-FPM worker a separate writable directory for shipment records:

    ```bash
    <copy>
    sudo install -d -m 0755 /var/www/relay/public
    sudo install -d -o apache -g apache -m 0750 /var/www/relay/data
    sudo install -m 0644 "$stage/public/index.php" "$stage/public/style.css" /var/www/relay/public/
    sudo semanage fcontext -a -t httpd_sys_rw_content_t '/var/www/relay/data(/.*)?'
    sudo restorecon -Rv /var/www/relay
    </copy>
    ```

    The Apache alias serves files under `public`. Shipment records stay in `data`. If `semanage` reports that the exact path rule already exists from an earlier run, repeat that command with `-m` in place of `-a`, then run `restorecon` again.

1. Use the supplied Apache configuration to map `/shipment/` to the app. Start with local access so you can verify the app from the VM:

    ```bash
    <copy>
    sed 's/Require all granted/Require local/' "$stage/shipment.conf" > "$stage/shipment-local.conf"
    sudo install -m 0644 "$stage/shipment-local.conf" /etc/httpd/conf.d/shipment.conf
    sudo apachectl configtest && sudo systemctl enable --now php-fpm && sudo systemctl reload httpd
    </copy>
    ```

    Expect `Syntax OK`. If a command fails, check `sudo journalctl -u httpd -u php-fpm -n 30 --no-pager` and resolve the error before continuing.

1. Confirm that Apache executes the PHP and that the stylesheet loads:

    ```bash
    <copy>
    curl --fail --silent --show-error http://127.0.0.1/shipment/ | grep -o '<title>[^<]*</title>'
    curl --fail --silent --show-error --output /dev/null http://127.0.0.1/shipment/style.css
    </copy>
    ```

    Expect `<title>Order 1042 | Shipment Tracker</title>` and a successful stylesheet request. If the app reports that records are unavailable, check that `/var/www/relay/data` is owned by `apache` and that `ls -Zd /var/www/relay/data` shows `httpd_sys_rw_content_t`.

1. Enable direct browser access to Shipment Tracker from your workstation. Use the VM's SSH session from the same workstation and network as your browser. Allow the SSH client's IP address and the VM's loopback addresses.

    ```bash
    <copy>
    client_ip=${SSH_CONNECTION%% *}
    test -n "$client_ip" &&
      sed "s/Require local/Require ip 127.0.0.1 ::1 $client_ip/" \
        "$stage/shipment-local.conf" > "$stage/shipment-direct.conf" &&
      sudo install -m 0644 "$stage/shipment-direct.conf" /etc/httpd/conf.d/shipment.conf &&
      sudo apachectl configtest &&
      sudo systemctl reload httpd
    </copy>
    ```

    After `Syntax OK`, open `http://<public-ip>/shipment/?order=1042` in your workstation browser. Replace `<public-ip>` with the VM's public IP from Lab 1 and keep the slash after `/shipment/`. Confirm that the page loads before you continue to Task 3. If the browser returns 403 Forbidden, check that the browser and SSH session use the same network. If it times out, check the HTTP access rules from Lab 1.

## Task 3: Record the shipment baseline on RHEL

1. In your workstation browser, open the direct Shipment Tracker URL you verified in Task 2, `http://<public-ip>/shipment/?order=1042`. Save the exact URL in your workshop notes for Lab 5.

1. Confirm that order **1042** shows **Packed** and that **Shipment history** lists the **Packed** event. Record its displayed UTC timestamp in your workshop notes on your computer. Leave the order **Packed** for the dispatch step in Lab 5.

1. In the VM SSH session, read the saved record:

    ```bash
    <copy>
    sudo cat /var/www/relay/data/1042.json
    </copy>
    ```

    Expect one `Packed` field with a numeric timestamp. Record that number next to the displayed UTC time so you can compare the exact saved value after migration. If the record is missing or already contains a `Dispatched` event, ask the workshop owner to review the baseline before continuing.

1. In the original VM SSH session, verify the OS and the original Apache application again:

    ```bash
    <copy>
    grep -E '^(ID|VERSION_ID)=' /etc/os-release
    curl --fail --silent --show-error http://127.0.0.1/ | grep -F MIGRATION_WORKLOAD_OK
    </copy>
    ```

    Expect `ID="rhel"`, `VERSION_ID="9.8"`, and `MIGRATION_WORKLOAD_OK`. The same RHEL VM now serves both applications.

1. Choose where to stop. You can pause with Shipment Tracker working on RHEL and keep order 1042 Packed for a later migration. Retained OCI resources can incur charges. If you finish here and want to release the workshop resources, follow the applicable Compute, storage, image, networking, and IAM cleanup steps in [Lab 8](../os-management-hub/os-management-hub.md).

    When you are ready to assess migration, take optional Lab 3 for command-line practice or continue to [Lab 4](../migration-readiness/migration-readiness.md).

## Learn More

- [Using PHP with Apache on RHEL 9](https://docs.redhat.com/en-us/documentation/red_hat_enterprise_linux/9/epub/installing_and_using_dynamic_programming_languages/using-the-php-scripting-language-with-a-web-server_assembly_using-the-php-scripting-language)
- [Using SELinux on RHEL 9](https://docs.redhat.com/en/documentation/red_hat_enterprise_linux/9/html-single/using_selinux/index)

## Acknowledgements

- Perside Foster, Principal Solution Engineer, Oracle
