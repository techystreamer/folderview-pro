# FolderView Pro (`folderview.pro`) for Unraid 7+

A community fork of **[FolderView3](https://github.com/chodeus/folder.view3)** for **Unraid 7.x** that organizes Docker containers and VMs into collapsible folders with **persistent drag-and-drop reordering**, **smart rule-based auto-grouping**, **Docker Compose stack discovery**, and a **zero-flicker CSS visibility engine**.

> **Upstream Attribution & Credits**
>
> FolderView Pro is built on top of the open-source MIT codebase created and maintained by:
> - **[chodeus/folder.view3](https://github.com/chodeus/folder.view3)** — FolderView3 (Unraid 7+ architecture, GraphQL/PHP integration, dashboard layouts, CSS Tool, autostart controls, and extensive bug fixes)
> - **[VladoPortos/folder.view2](https://github.com/VladoPortos/folder.view2)** — FolderView2
> - **[scolcipitato/folder.view](https://github.com/scolcipitato/folder.view)** — Original FolderView
>
> All original MIT copyright notices are preserved in [LICENSE.md](LICENSE.md). If you are looking for the original upstream project, please check out **[FolderView3](https://github.com/chodeus/folder.view3)**.

---

## Screenshots & What's New

### 1. Drag-and-Drop Reordering & Zero-Flicker Folders (Docker & VM Tabs)
FolderView Pro integrates cleanly with Unraid's native **Lock / Unlock** button on both the **Docker** and **VM** tabs. While locked, rows stay safely locked in place; click Unraid's **Unlock** icon to reveal the orange **drag-and-drop mover handles (`↕`)** and drag folders or containers into any order, automatically persisting straight back to Unraid's `UserPrefs.php` and server-side autostart order.

![FolderView Pro — Persistent Drag-and-Drop Mover Handles and Zero-Flicker Folder List](docs/screenshots/drag-and-drop-folders.png)

### 2. Smart Auto-Grouping Presets, Network Rules & Docker Compose Stack Discovery
In the **Add / Edit Folder** page, FolderView Pro adds a **Quick Smart Presets** dropdown right alongside the Regex field so newly installed containers categorize themselves automatically with zero manual assignment:
- **Built-in Smart Presets (`tag:*`):** One-click grouping for **Media Managers** (`tag:arr` — Sonarr, Radarr, Prowlarr, Lidarr, Bazarr...), **Media Streaming** (`tag:media` — Plex, Jellyfin, Emby, Audiobookshelf...), **Download Clients** (`tag:downloaders`), **Network & VPN** (`tag:networking`), **Smart Home & IoT** (`tag:automation`), **Databases & Cache** (`tag:database`), and **Monitoring & Dashboards** (`tag:monitoring`).
- **Dynamic Network Rules (`net:*`):** Match containers automatically by Docker network / subnet (e.g., `net:br0`, `net:proxynet`).
- **Native Docker Compose Stacks (`compose:*`):** Auto-discovers active `com.docker.compose.project` labels and populates a **Detected Docker Compose Stacks** picker so multi-container stacks stay neatly grouped.
- **Enhanced Regex Matching:** Case-insensitive by default and evaluates against **both** container name and Docker image repository.

![FolderView Pro — Edit Folder Smart Auto-Grouping Presets Dropdown](docs/screenshots/smart-presets-rules.png)

---

## Under the Hood: Eliminating Flicker, Layout Thrashing & Scroll Jumps

Unraid's Docker and VM pages poll container/VM telemetry every few seconds (`loadlist()`). Traditional folder implementations intercept those polls by physically detaching child `<tr>` elements from `#docker_list` and reparenting them inside hidden `.folder-storage` containers inside table cells — and then detaching and re-inserting them back into `<tbody>` on every expand/collapse or poll cycle. On larger servers (20+ containers), this triggers visible UI flicker, browser scroll jumps, and gradual memory leaks from orphaned event listeners and per-row observers.

**FolderView Pro refactors the rendering lifecycle to eliminate DOM tearing:**
- **In-Place CSS Visibility Toggling:** Child container and VM `<tr>` rows stay permanently at the root of `#docker_list` / `#kvm_list` (maintaining valid HTML table semantics). Expanding or collapsing a folder simply flips a lightweight state attribute (`data-folder-state="collapsed|expanded"`) and applies `tr.folder-child-hidden { display: none !important; }` — **0 row reparenting, 0 flicker**.
- **Single Root `MutationObserver`:** Replaces dozens of per-element DOM observers with a single scoped observer attached to `#docker_list` (`attributeFilter: ['class']`), preventing memory buildup when the Unraid tab stays open for days.
- **Scroll Position Preservation:** Uses `requestAnimationFrame` scroll anchoring during `createFolders()` in both `docker.js` and `vm.js` so background telemetry polls never jump your scroll position mid-browse.
- **In-Place Preview Rendering:** Collapsed folder previews clone icons cleanly from in-place rows without traversing detached storage nodes.

---

## Installation

Install from **Community Applications** (search **FolderView Pro**), or manually via **Plugins → Install Plugin**:

```text
https://raw.githubusercontent.com/techystreamer/folderview-pro/main/folderview.pro.plg
```

**Minimum Unraid Version:** `7.0.0`

### Switching from FolderView3
Only one FolderView plugin should be installed at a time:
1. Install **FolderView Pro** (existing `/boot/config/plugins/folder.view3/` configs, themes, and scripts are copied automatically on first install, and both `folderview.pro` and `folder.view3` Docker labels are supported).
2. Remove **FolderView3** from the **Plugins** tab so both plugins do not run simultaneously.
3. Hard-refresh your browser (`Ctrl/Cmd + Shift + R`).

---

## Support & Issues

Please post questions, feedback, or bug reports for this fork in:
- **Unraid Support Forum:** https://forums.unraid.net/topic/201623-plugin-folderview-pro-smart-rules-compose-stacks-zero-flicker-folders-for-unraid-7x/
- **GitHub Issues:** https://github.com/techystreamer/folderview-pro/issues

*(Please do not report FolderView Pro issues on the upstream FolderView3 thread.)*

---

## License

MIT License — see [LICENSE.md](LICENSE.md). Upstream copyright belongs to `chodeus` and prior FolderView contributors; fork modifications copyright `techystreamer`.
