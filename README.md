# Better Search

> **Deprecated: merged into Better Hosts View 1.1.0.**
>
> This module is retained as a legacy archive. Its host-list and global-search enhancements, including scalar result counting, are now maintained in [Better Hosts View](https://github.com/manuello1996/zabbix-module-better-monitoring). Use Better Hosts View for new installations and future updates.
>
> **Keep Better Search disabled when using Better Hosts View 1.1.0 or later.** Both modules declare the same host-search actions and cannot be enabled together.

Extends host name searches to also match host inventory notes in host lists and global search.

## Module information

| Field | Value |
| --- | --- |
| Module ID | `better-search` |
| Namespace | `BetterSearch` |
| Version | `1.0.0` |
| Author | Manuel Pesenti |
| Manifest version | `2.0` |

## Features

- Extends the **Name** filter in **Data collection -> Hosts** to match `inventory.notes`.
- Extends the **Name** filter in **Monitoring -> Hosts** to match `inventory.notes`.
- Includes inventory-note matches in global search host results.
- Keeps existing host search matches and merges additional matches by host ID.
- Uses frontend action overrides without modifying core files.

## Compatibility

- Zabbix 7.0+; a specific tested release is not recorded for this module.
- Applies to configuration and monitoring host lists and global search host results (`zabbix.php?action=search`).
- No build step or additional dependencies are required.

## Installation

For new installations, use **Better Hosts View 1.1.0 or later** instead of enabling this module. The sections below describe the legacy implementation for reference.

## Migration to Better Hosts View

1. Disable **Better Search** under **Administration -> General -> Modules** before installing or updating the replacement.
2. Install or update **Better Hosts View** at `modules/zabbix-module-better-hosts-view` inside the Zabbix frontend directory.
3. Scan the modules directory if needed, enable **Better Hosts View**, and grant access to it in the relevant user roles.
4. Refresh the browser. Open **User settings -> Hosts views** to select inventory columns and control **Search inventory notes**, which is enabled by default.
5. Leave Better Search disabled. Its directory may be retained as an archive or removed after migration.

Existing Better Hosts View column preferences are preserved. Better Search has no per-user settings requiring migration.

## Configuration

The legacy module has no additional settings. In the replacement, inventory-note matching can be controlled independently of displayed columns under **User settings -> Hosts views**.

## Usage

1. Open **Data collection -> Hosts** or **Monitoring -> Hosts**.
2. Enter text from a host name or its inventory **Notes** in the **Name** filter and apply the filter.
3. Alternatively, enter the text in Zabbix's global search to include inventory-note matches in the host results.

## Screenshots

No screenshots are currently included.

## How it works

Overrides the `host.list`, `host.view.refresh`, and `search` actions. The controllers perform the existing host search and an additional Zabbix API query using `searchInventory.notes`, then merge results by host ID. Native views render the results. No core files are modified.

## Notes

- The filter label remains **Name** even though it also matches inventory notes.
- Only the inventory `notes` field is added to search; other inventory fields are outside the current scope.
- The module extends matching without adding inventory columns or changing stored host data.

## Uninstallation

Keep **Better Search** disabled under **Administration -> General -> Modules** after migration. Removing its directory does not remove host inventory data or the replacement module's preferences. If no replacement is enabled, disabling it restores native search behavior.
