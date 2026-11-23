# FolderView Pro: Architecture, Roadmap & Change Tracker

This document tracks the technical architecture, development phases, and exact changes made at each step of the **FolderView Pro** overhaul for Unraid 6.12+ and 7.x.

---

## 🗺️ 4-Phase Development Roadmap

| Phase | Title | Key Objective | Status |
| :--- | :--- | :--- | :--- |
| **Phase 1** | **Foundation & Performance Overhaul** | Replace DOM-destructive row reparenting with CSS state toggle & `MutationObserver` | ✅ Complete |
| **Phase 2** | **Smart Auto-Grouping Rules** | Tag and regex rules for automatic container sorting | 🔄 In Progress |
| **Phase 3** | **Docker Compose Stack Integration** | Native detection and grouping of `com.docker.compose.project` stacks | ⏳ Planned |
| **Phase 4** | **Packaging & Community Release** | GitHub Actions build pipeline, `.txz` releases, and `.plg` XML installer | ⏳ Planned |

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
    B --> C["MutationObserver detects row status changes"]
    C --> D["Child &lt;tr&gt; remain permanently at table root"]
    D --> E["Folder parent: data-folder-state='collapsed|expanded'"]
    E --> F["CSS rules toggle visibility via display: none / table-row"]
    F --> G["User Clicks Expand/Collapse"]
    G --> H["Instant CSS attribute toggle (0 DOM mutations, 0 scroll jumps)"]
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
- [ ] **Step 2.1:** Implement tag-based classification engine.
- [ ] **Step 2.2:** Add dynamic regex auto-assignment rules for newly added containers (*arr, media, networking).
- [ ] **Step 2.3:** Priority resolution (explicit assignment > rule matching > default).

### Phase 3: Docker Compose Stack Integration
- [ ] **Step 3.1:** Inspect container labels for `com.docker.compose.project` and `com.docker.compose.service`.
- [ ] **Step 3.2:** Auto-generate virtual folder stacks for compose environments.
- [ ] **Step 3.3:** Bulk stack actions (start/stop/restart compose stack).

### Phase 4: Packaging & Community Release
- [ ] **Step 4.1:** Automated GitHub Actions build workflow for `.txz` Slackware packages.
- [ ] **Step 4.2:** Dynamic `.plg` XML manifest generator with MD5 integrity checks.
- [ ] **Step 4.3:** CA (Community Applications) compliance and documentation.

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

