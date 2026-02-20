# Better Search

Extends **Configuration -> Hosts** search to also match host inventory fields.

## Current scope
- `Data collections -> Hosts` name filter also matches `inventory.notes`.
- `Monitoring -> Hosts` name filter also matches `inventory.notes`.
- Global search (`action=search`) host results also match `inventory.notes`.
- No Zabbix core files are modified.
- Implemented as frontend module action overrides.

## Compatibility
- Zabbix 7.0+

## Install
1. Place this module under `modules/zabbix-module-better-search`.
2. In Zabbix UI, go to **Administration -> General -> Modules**.
3. Scan, enable **Better Search**, and grant role permission for the module.

## Notes
- The filter field label remains **Name**; behavior is expanded to include `Inventory.notes`.
- This is designed as phase 1 and can be extended to additional inventory fields later.
