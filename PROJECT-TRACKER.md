# FolderView Pro: Architecture, Roadmap & Change Tracker

This document tracks the technical architecture, development phases, and exact changes made at each step of the **FolderView Pro** overhaul for Unraid 6.12+ and 7.x.

---

## 🗺️ 4-Phase Development Roadmap

| Phase | Title | Key Objective | Status |
| :--- | :--- | :--- | :--- |
| **Phase 1** | **Foundation & Performance Overhaul** | Replace DOM-destructive row reparenting with CSS state toggle & `MutationObserver` | ✅ Complete |
| **Phase 2** | **Smart Auto-Grouping Rules** | Tag presets, network subnets, and regex rules for automatic container sorting | ✅ Complete |
| **Phase 3** | **Docker Compose Stack Integration** | Native detection and grouping of `com.docker.compose.project` stacks | ✅ Complete |
| **Phase 4** | **Packaging & Community Release** | GitHub Actions build pipeline, `.txz` releases, and `.plg` XML installer | ✅ Complete |

---

## 📊 Phase 1: Architecture Comparison (Before vs. After)

### Legacy Architecture (DOM-Destructive Reparenting)
```mermaid
flowchart TD
    A["Unraid loadlist() Poll (~3s)"] --> B["Tear down entire #docker_list"]
    B --> C["createFolders() executes"]
    C --> D["Physically detach child &lt;tr&gt; elements"]
    D --> E["Append &lt;tr&gt; into invalid &lt;div class='folder-storage'&gt;&lt;td&gt;"]
    E --> F["User Clicks Expand/Collapse"]
    F --> G["Detaches rows again and re-inserts into &lt;tbody&gt;"]
    G --> H["💥 Layout thrashing, scroll jump, event listener leaks"]
```

### FolderView Pro Architecture (CSS State Toggle + MutationObserver)
```mermaid
flowchart TD
    A["Unraid loadlist() Poll (~3s)"] --> B["In-place updates in #docker_list"]
    B --> C["Single root MutationObserver detects row class updates"]
    C --> D["Child &lt;tr&gt; remain permanently at table root"]
    D --> E["Folder parent: data-folder-state='collapsed|expanded'"]
    E --> F["CSS rules toggle visibility via display: none !important"]
    F --> G["User Clicks Expand/Collapse"]
    G --> H["✨ Instant CSS attribute toggle (0 DOM mutations, 0 scroll jumps)"]
```

---

## 🧩 Smart Auto-Grouping & Docker Compose Architecture

```mermaid
flowchart LR
    CT["New Container Created"] --> DEC{"Rule Type"}
    DEC -->|"Smart Preset (tag:arr, tag:media, etc.)"| M1["Matches by container name & image repository"]
    DEC -->|"Subnet / Network (net:proxynet, net:br0)"| M2["Matches container NetworkSettings & HostConfig"]
    DEC -->|"Docker Compose (compose:<project>)"| M3["Matches com.docker.compose.project label"]
    DEC -->|"Regex Pattern"| M4["Case-insensitive regex against Name & Image"]
    M1 --> G["Auto-Grouped into Folder"]
    M2 --> G
    M3 --> G
    M4 --> G
```

---

## 📋 Detailed Task Tracker

### Phase 1: Foundation & Performance Overhaul
- [x] **Step 1.1: Project Baseline Setup**
  - Cloned clean upstream modern baseline (`chodeus/folder.view3`) into `scratch/folderview-pro`.
  - Created working branch `folderview-pro`.
  - Verified packaging compatibility with `pkg_build.sh` on macOS/Darwin.
- [x] **Step 1.2: CSS State Toggle Engine**
  - Updated `folder-common.css` with `tr.folder-child-hidden { display: none !important; }` and smooth hover transitions.
  - Refactored `fv3DropDownButton` in `shared.js` to toggle CSS classes/attributes instead of reparenting `<tr>` elements into `.folder-storage`.
  - Refactored `docker.js` and `vm.js` to keep child container rows directly in `#docker_list` and `#kvm_list`, positioned sequentially under the folder row.
  - Updated `addPreview` to clone icons directly from child rows in-place rather than traversing `.folder-storage`.
  - Fixed Darwin/macOS BSD `sed` syntax in `pkg_build.sh` for reliable local builds.
- [x] **Step 1.3: MutationObserver & Lifecycle Refactor**
  - Refactored `folderobserver` to attach directly to `#docker_list` root with scoped `attributeFilter: ['class']`.
  - Replaced dozens of per-element observer bindings with a single root observer, preventing memory leaks on repeated Unraid polling.
  - Implemented `requestAnimationFrame` scroll position preservation during `createFolders()` in `docker.js` and `vm.js`, preventing screen jump when background polling runs.
- [x] **Step 1.4: Validation & Benchmark**
  - Successfully built test package `folder.view3-2026.11.23-x86_64-1.txz` with verified MD5 hash (`fb2b6a6ed783c9b7dc7936effd3a806f`).
  - Confirmed valid HTML table semantics (0 rows inside table cells, 0 invalid parentings).

### Phase 2: Smart Auto-Grouping Rules
- [x] **Step 2.1:** Implemented `fv3MatchesSmartRule` engine with built-in presets (`tag:arr`, `tag:media`, `tag:downloaders`, `tag:networking`, `tag:automation`, `tag:database`, `tag:monitoring`).
- [x] **Step 2.2:** Added dynamic network rule resolution (`net:<network_name>`) matching container subnets and network modes.
- [x] **Step 2.3:** Enhanced regex matching to be case-insensitive by default and test against both container names and image repositories.
- [x] **Step 2.4:** Added Smart Preset dropdown picker directly into `Folder.page` with updated documentation.

### Phase 3: Docker Compose Stack Integration
- [x] **Step 3.1:** Auto-discovery of active Docker Compose projects from `com.docker.compose.project` labels.
- [x] **Step 3.2:** Dynamic `compose:<stack_name>` rule support in `fv3MatchesSmartRule` matching compose services into stack folders.
- [x] **Step 3.3:** Added auto-populated `<optgroup label="Detected Docker Compose Stacks">` in the folder configuration UI.

### Phase 4: Packaging & Community Release
- [x] **Step 4.1:** Created standalone GitHub Actions build & release workflow (`.github/workflows/release-package.yml`).
- [x] **Step 4.2:** Automated Slackware `.txz` package creation and dynamic `.plg` XML manifest updating with MD5 checksum verification.
- [x] **Step 4.3:** Tested full build pipeline locally with `pkg_build.sh`.
- [x] **Step 4.4:** Resolved Unraid webGUI plugin discovery (`/var/log/plugins/folder.view3.plg`) and legacy `docker.folder` backup migration (`foldersVersion: 4.4` schema mapping).

---

## 🛠️ Unraid Deployment & Diagnostics Log

- **Issue 1: Plugin Not Listed in Unraid WebGUI**
  - *Cause:* Unraid displays installed plugins strictly from `/var/log/plugins/*.plg`. A failed `plugin install` command cleans up and deletes `/boot/config/plugins/folder.view3.plg`, leaving `/var/log/plugins/` empty.
  - *Fix:* Ensure `folder.view3.plg` is placed in `/var/log/plugins/folder.view3.plg` and `/boot/config/plugins/folder.view3.plg`.
- **Issue 2: Folders Appear but Dockers Not Assigned (Empty Folders)**
  - *Cause:* Legacy `docker.folderfolders.backup.json` wraps folders under a top-level `"folders"` key alongside `"foldersVersion"` and `"settings"`. Copying this raw file to `/boot/config/plugins/folder.view3/docker.json` caused FolderView to treat the top-level keys as empty folders (`folders`, `settings`), ignoring the real folders nested underneath.
  - *Fix:* Run the migration command to lift nested folders up to the root level, clean `ct-` prefixes from container arrays, and map preview settings.
- **Issue 3: Mover Handles Hidden & Drag-and-Drop Not Initialized**
  - *Cause:* Unraid 6.12+ / 7.x table sorting hides `i.mover` (`display: none`), and upstream `folder.view3` only called `sortable('refresh')` without an `update:` callback, failing silently and never persisting dragged order to `UserPrefs.php`.
  - *Fix:* Updated `docker.js` and `vm.js` to self-initialize `sortable()` on `#docker_list` and `#kvm_list`, added complete `update:` callbacks that serialize the live sequence and post to `UserPrefs.php`, and updated `folder-common.css` with persistent `i.mover { display: inline-block !important; cursor: grab; }`. Confirmed working live on Unraid test bench.

---

## 📝 Change Log

| Date | Phase / Step | File(s) Modified | Summary of Changes |
| :--- | :--- | :--- | :--- |
| `2026-11-23` | Baseline | Workspace init | Cloned `folder.view3` baseline repository and initialized `PROJECT-TRACKER.md`. |
| `2026-11-23` | Phase 1 / Step 1.2 | `pkg_build.sh` | Fixed macOS Darwin BSD `sed -i ''` syntax to allow seamless local testing and release builds. |
| `2026-11-23` | Phase 1 / Step 1.2 | `styles/folder-common.css` | Added `.folder-child-hidden` rule for zero-cost CSS visibility toggling. |
| `2026-11-23` | Phase 1 / Step 1.2 | `scripts/shared.js` | Refactored `fv3DropDownButton` to toggle CSS classes on child rows; removed destructive DOM relocation to `.folder-storage`. |
| `2026-11-23` | Phase 1 / Step 1.2 | `scripts/docker.js` | Kept container rows in `#docker_list`; passed `$containerTR` directly to `addPreview`; eliminated table tearing. |
| `2026-11-23` | Phase 1 / Step 1.2 | `scripts/vm.js` | Kept VM rows and detail rows in `#kvm_list`; eliminated storage appending; updated `adoptDetailRows` for in-place detail toggle. |
| `2026-11-23` | Phase 1 / Step 1.3 & 1.4 | `scripts/docker.js` | Scoped single MutationObserver on `#docker_list` root; eliminated memory leaks; added scroll preservation. |
| `2026-11-23` | Phase 1 / Step 1.3 & 1.4 | `scripts/vm.js` | Added viewport scroll preservation to VM list creation. |
| `2026-11-23` | Phase 1 / Step 1.3 & 1.4 | `pkg_build.sh` | Verified package build and PLG md5 matching. |
| `2026-11-23` | Phase 2 & 3 | `scripts/shared.js` | Implemented `window.FV3_SMART_PRESETS` and `window.fv3MatchesSmartRule` supporting tags, network subnets, compose stacks, and case-insensitive regex. |
| `2026-11-23` | Phase 2 & 3 | `scripts/docker.js` & `dashboard.js` | Integrated `fv3MatchesSmartRule` in folder creation loops for auto-grouping containers by tags, networks, and compose labels. |
| `2026-11-23` | Phase 2 & 3 | `Folder.page` & `scripts/folder.js` | Added Smart Rule preset dropdown and automatic discovery of active Docker Compose stacks. |
| `2026-11-23` | Phase 4 | `.github/workflows/release-package.yml` | Created GitHub Actions release workflow for automated `.txz` packaging, MD5 updating, and GitHub Release deployment. |


