# [Plugin] FolderView Pro — Smart Rules, Compose Stacks & Zero-Flicker Folders for Unraid 7.x

**GitHub:** https://github.com/techystreamer/folderview-pro  
**Plugin URL (Manual Install):** `https://raw.githubusercontent.com/techystreamer/folderview-pro/main/folderview.pro.plg`  
**Minimum Unraid Version:** 7.0.0

---

## Overview
**FolderView Pro** (`folderview.pro`) is a modernized, performance-focused fork and overhaul of FolderView3 (building on the great work of `chodeus`, `VladoPortos`, and `scolcipitato`). It organizes your Docker containers and VMs into collapsible, drag-and-drop folders on the **Docker**, **VMs**, and **Dashboard** pages while eliminating UI stutter and manual container sorting.

## Key Features
- **Zero-Flicker CSS Architecture & Single `MutationObserver`:** Child container/VM rows stay permanently in place in `#docker_list` / `#kvm_list` and toggle via pure CSS (`display: none !important`) instead of tearing down and reparenting `<tr>` rows on every Unraid telemetry poll — eliminating scroll jumps, flicker, and tab memory leaks.
- **Smart Auto-Grouping Rules:** Automatically assign newly installed containers using built-in presets (`tag:arr`, `tag:media`, `tag:downloaders`, `tag:networking`, `tag:automation`, `tag:database`, `tag:monitoring`), dynamic network rules (`net:br0`, `net:proxynet`, etc.), and case-insensitive regex matching against both container name and image repository.
- **Native Docker Compose Stack Grouping:** Automatically discovers active `com.docker.compose.project` labels and lets you group entire Compose stacks with `compose:<stack_name>` rules.
- **Reliable Drag-and-Drop Reordering:** Self-initializing jQuery UI sortable with persistent mover handles and automatic saving back to Unraid `UserPrefs.php` for both Docker and VMs.
- **Seamless Migration from FolderView3:** On first install, existing `/boot/config/plugins/folder.view3/` folders, order, settings, and custom themes are automatically copied to `folderview.pro`. Both `folderview.pro` and legacy `folder.view3` Docker labels are supported.

## Upgrading from FolderView3
1. Install **FolderView Pro** (your existing `folder.view3` config is copied automatically on first install).
2. Remove `folder.view3` from the **Plugins** tab so both plugins don't run side-by-side.
3. Hard-refresh your browser (`Ctrl/Cmd + Shift + R`).

## Support & Bug Reports
Please post questions or feedback in this thread, or open an issue on GitHub:  
https://github.com/techystreamer/folderview-pro/issues
