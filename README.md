# FolderView Pro (`folderview.pro`) for Unraid 7+

A community fork of **[FolderView3](https://github.com/chodeus/folder.view3)** for **Unraid 7.x** that organizes Docker containers and VMs into collapsible folders with smart rule-based auto-grouping, Docker Compose stack discovery, and zero-flicker CSS row toggling.

> **Upstream Attribution & Credits**
>
> FolderView Pro is built on top of the open-source MIT codebase created and maintained by:
> - **[chodeus/folder.view3](https://github.com/chodeus/folder.view3)** — FolderView3 (Unraid 7+ architecture, GraphQL/PHP integration, dashboard layouts, CSS Tool, autostart controls, and extensive bug fixes)
> - **[VladoPortos/folder.view2](https://github.com/VladoPortos/folder.view2)** — FolderView2
> - **[scolcipitato/folder.view](https://github.com/scolcipitato/folder.view)** — Original FolderView
>
> All original MIT copyright notices are preserved in [LICENSE.md](LICENSE.md). If you are looking for the original upstream project, please check out **[FolderView3](https://github.com/chodeus/folder.view3)**.

---

## What FolderView Pro Adds / Changes

Built on the `FolderView3` foundation, this fork focuses on:

- **Zero-Flicker CSS Visibility Toggling & Single `MutationObserver`:** Child container and VM rows stay in place inside `#docker_list` / `#kvm_list` and toggle via CSS (`display: none !important`) rather than tearing down and reparenting DOM rows on Unraid's telemetry polling intervals, reducing scroll jumps and flicker.
- **Smart Auto-Grouping Rules:** Assign new containers automatically using built-in presets (`tag:arr`, `tag:media`, `tag:downloaders`, `tag:networking`, `tag:automation`, `tag:database`, `tag:monitoring`), dynamic network rules (`net:br0`, `net:proxynet`, etc.), and case-insensitive regex matching against both container name and image repository.
- **Native Docker Compose Stack Discovery:** Automatically detects active `com.docker.compose.project` labels so entire stacks can be grouped using `compose:<stack_name>` rules.
- **Drag-and-Drop Reordering Persistence:** Self-initializing jQuery UI sortable with persistent mover handles synced back to Unraid `UserPrefs.php` for both Docker and VMs.
- **Non-Destructive First-Time Config Migration:** On first install, existing `/boot/config/plugins/folder.view3/` configuration files, themes, and scripts are copied into `/boot/config/plugins/folderview.pro/`, with dual Docker label compatibility (`folderview.pro` and `folder.view3`).

---

## Installation

Install from **Community Applications** (search **FolderView Pro**), or manually via **Plugins → Install Plugin**:

```text
https://raw.githubusercontent.com/techystreamer/folderview-pro/main/folderview.pro.plg
```

**Minimum Unraid Version:** `7.0.0`

### Switching from FolderView3
Only one FolderView plugin should be installed at a time:
1. Install **FolderView Pro** (existing `folder.view3` settings are copied automatically on first install).
2. Remove **FolderView3** from the **Plugins** tab so both plugins do not run simultaneously.
3. Hard-refresh your browser (`Ctrl/Cmd + Shift + R`).

---

## Support & Issues

Please report bugs or feedback for this fork at:
- **GitHub Issues:** https://github.com/techystreamer/folderview-pro/issues

*(Please do not report FolderView Pro issues on the upstream FolderView3 thread.)*

---

## License

MIT License — see [LICENSE.md](LICENSE.md). Upstream copyright belongs to `chodeus` and prior FolderView contributors; fork modifications copyright `techystreamer`.
