# Item Value Image - Zabbix Module

This widget module is meant display an image based on item value thresholds.

Features:
* XXXXXXXXXXXX

## Installation

1. **Download and Deploy**:
   ```bash
   # 1. Create the directory in standard Zabbix installation path
   sudo mkdir -p /usr/share/zabbix/ui/modules/item_value_image

   # 2. Download and extract
   curl -L https://github.com/efcamp/item_value_image/archive/refs/heads/main.tar.gz \
   | sudo tar -xz -C /usr/share/zabbix/ui/modules/item_value_image --strip-components=1 \
   --exclude='.gitattributes' --exclude='LICENSE' --exclude='README.md'
   ```

2. **Permissions**:
   Set the correct ownership and permissions so the web server can read the module files. (Assuming `www-data` is your web user, change if different):
   ```bash
   # Change ownership to web user
   sudo chown -R www-data:www-data /usr/share/zabbix/ui/modules/item_value_image

   # Set directory permissions to 755 and files to 644
   sudo find /usr/share/zabbix/ui/modules/item_value_image -type d -exec chmod 755 {} +
   sudo find /usr/share/zabbix/ui/modules/item_value_image -type f -exec chmod 644 {} +
   ```

3. **Activation**:
   * Log in to your Zabbix Frontend as an Admin.
   * Go to **Administration** > **General** > **Modules**.
   * Click **Scan modules**.
   * Locate **Item Value Image** in the list and change its status to **Enabled**.
   
## Configuration
1. **xxxxxxxxxx**:
   * In the **xxxxxxxxxxx** field, enter the **xxxxxxxx**:**xxxxxx**:**xxxxxxx**
      * xxxx: 
