(function () {
  const root = document.getElementById("resourceWarehouse");
  if (!root) return;

  const tabs = Array.from(root.querySelectorAll(".rw-tab"));
  const panels = Array.from(root.querySelectorAll(".rw-tabpanel"));

  function setActiveTab(name) {
    tabs.forEach(btn => {
      const isOn = btn.getAttribute("data-rw-tab") === name;
      btn.classList.toggle("is-active", isOn);
      btn.setAttribute("aria-selected", isOn ? "true" : "false");
    });

    panels.forEach(p => {
      const isOn = p.getAttribute("data-rw-panel") === name;
      p.classList.toggle("is-active", isOn);
    });
  }

  tabs.forEach(btn => {
    btn.addEventListener("click", () => {
      setActiveTab(btn.getAttribute("data-rw-tab"));
    });
  });

  // =========================
  // TABLE FILTERING
  // =========================
  const table = root.querySelector("#rwTable");
  let currentTagFilter = ""; // remember active tag filter

  function showAllRows() {
    if (!table) return;
    const rows = Array.from(table.querySelectorAll("tbody tr"));
    rows.forEach(r => r.style.display = "");
  }

  function filterRowsByTag(tag) {
    if (!table) return;
    currentTagFilter = String(tag || "").trim();

    const rows = Array.from(table.querySelectorAll("tbody tr"));
    const needle = currentTagFilter.toLowerCase();

    if (!needle) {
      showAllRows();
      return;
    }

    rows.forEach(r => {
      const tags = (r.getAttribute("data-rw-tags") || "").toLowerCase();
      r.style.display = tags.includes(needle) ? "" : "none";
    });
  }

  // =========================
  // SIDEBAR TREE: expand/collapse + default filter on node click
  // =========================
  const tree = root.querySelector("#rwTree");
  if (tree) {
    tree.addEventListener("click", (e) => {
      const nodeBtn = e.target.closest(".rw-node-btn");
      if (!nodeBtn) return;

      const node = nodeBtn.closest(".rw-node");
      if (!node) return;

      // expand/collapse
      const expanded = node.classList.contains("is-expanded");
      node.classList.toggle("is-expanded", !expanded);
      node.classList.toggle("is-collapsed", expanded);

      // NEW: if node has a default filter, apply it to the table
      const defaultTag = nodeBtn.getAttribute("data-rw-filter-default");
      if (defaultTag) {
        filterRowsByTag(defaultTag);
      }
    });
  }

  // Leaf filter buttons (existing behavior)
  root.addEventListener("click", (e) => {
    const leafBtn = e.target.closest(".rw-leaf-btn");
    if (!leafBtn) return;

    const tag = leafBtn.getAttribute("data-rw-filter");
    if (!tag) return;

    filterRowsByTag(tag);
  });

  // Expand/Collapse all (existing behavior)
  root.addEventListener("click", (e) => {
    const actionBtn = e.target.closest("[data-rw-action]");
    if (!actionBtn) return;

    const action = actionBtn.getAttribute("data-rw-action");
    if (!action) return;

    const nodes = Array.from(root.querySelectorAll(".rw-node"));

    if (action === "expandAll") {
      nodes.forEach(n => {
        n.classList.add("is-expanded");
        n.classList.remove("is-collapsed");
      });
    }

    if (action === "collapseAll") {
      nodes.forEach(n => {
        n.classList.remove("is-expanded");
        n.classList.add("is-collapsed");
      });
    }
  });

  // =========================
  // TABLE: Parent -> toggle children
  // Parent row example:
  // <tr class="rw-parent-row" data-toggle="duplex" ...>
  // Child row example:
  // <tr class="rw-child-row duplex-child" ...>
  // =========================
  function getChildRowsForToggleKey(toggleKey) {
    if (!table) return [];
    const key = String(toggleKey || "").trim();
    if (!key) return [];

    // supports your existing "duplex-child" convention
    const byClass = Array.from(table.querySelectorAll("tbody tr." + CSS.escape(key + "-child")));

    // also supports a more explicit attribute if you later want it:
    // <tr class="rw-child-row" data-parent="duplex">
    const byAttr = Array.from(table.querySelectorAll('tbody tr[data-parent="' + key.replace(/"/g, '\\"') + '"]'));

    // merge unique
    const set = new Set([...byClass, ...byAttr]);
    return Array.from(set);
  }

  function setChildRowsVisible(rows, visible) {
    rows.forEach(r => {
      r.style.display = visible ? "" : "none";
    });
  }

  // Optional: hide all child rows on load (ONLY if you added .rw-child-row{display:none} you can skip this)
  // If you DID NOT add that CSS and still want children hidden by default, uncomment this block:
  /*
  if (table) {
    const allChildRows = Array.from(table.querySelectorAll("tbody tr.rw-child-row"));
    allChildRows.forEach(r => r.style.display = "none");
  }
  */

  root.addEventListener("click", (e) => {
    // click on the parent row OR any link inside it
    const tr = e.target.closest("tr.rw-parent-row");
    if (!tr || !table || !table.contains(tr)) return;

    // don’t navigate if parent link is "#"
    const a = e.target.closest("a");
    if (a && (a.getAttribute("href") || "") === "#") {
      e.preventDefault();
    }

    const key = tr.getAttribute("data-toggle");
    if (!key) return;

    const kids = getChildRowsForToggleKey(key);
    if (!kids.length) return;

    // Determine current visibility (if ANY kid visible, treat as expanded)
    const anyVisible = kids.some(r => (r.style.display !== "none"));

    // Toggle
    setChildRowsVisible(kids, !anyVisible);

    // Reapply current tag filter so toggling doesn't reveal wrong category
    if (currentTagFilter) {
      filterRowsByTag(currentTagFilter);
    }
  });

  // =========================
  // SEARCH (filters visible rows by title text)
  // =========================
  const searchInput = root.querySelector("#rwSearchInput");

  function runSearch() {
    if (!table) return;
    const q = String(searchInput ? searchInput.value : "").trim().toLowerCase();
    const rows = Array.from(table.querySelectorAll("tbody tr"));

    if (!q) {
      // if a tag filter exists, keep it; otherwise show all
      if (currentTagFilter) filterRowsByTag(currentTagFilter);
      else showAllRows();
      return;
    }

    rows.forEach(r => {
      const titleCell = r.querySelector("td");
      const txt = (titleCell ? titleCell.textContent : "").toLowerCase();
      r.style.display = txt.includes(q) ? "" : "none";
    });
  }

  root.addEventListener("click", (e) => {
    const btn = e.target.closest('[data-rw-action="runSearch"]');
    if (!btn) return;
    runSearch();
  });

  if (searchInput) {
    searchInput.addEventListener("keydown", (e) => {
      if (e.key === "Enter") {
        e.preventDefault();
        runSearch();
      }
    });
  }

  // Pagination button highlight (existing behavior)
  root.addEventListener("click", (e) => {
    const pageBtn = e.target.closest(".rw-page");
    if (!pageBtn) return;

    const pages = Array.from(root.querySelectorAll(".rw-page"));
    pages.forEach(p => p.classList.remove("is-active"));
    pageBtn.classList.add("is-active");
  });

  // OPTIONAL: start on "Oligo Modification by Property" automatically on load
  // (because your node-btn has data-rw-filter-default="oligo-mod-property")
  const firstDefault = root.querySelector('.rw-node-btn[data-rw-filter-default]');
  if (firstDefault) {
    const defaultTag = firstDefault.getAttribute("data-rw-filter-default");
    if (defaultTag) filterRowsByTag(defaultTag);
  }
})();