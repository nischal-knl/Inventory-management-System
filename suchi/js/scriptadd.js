document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.getElementById("searchInput");
    const tableBody = document.querySelector("#productTable tbody");
    const noResultMsg = document.getElementById("noResultMsg");
    const searchButton = document.getElementById("searchIcon");

    const originalRows = Array.from(tableBody.querySelectorAll("tr"));

    searchButton.addEventListener("click", function (e) {
        e.preventDefault();

        const searchText = searchInput.value.trim().toLowerCase();
        tableBody.innerHTML = "";

        if (searchText === "") {
            noResultMsg.style.display = "none";
            // Show all rows without highlights
            originalRows.forEach(row => {
                resetHighlight(row);
                tableBody.appendChild(row);
            });
            return;
        }

        const matched = [];
        const unmatched = [];

        originalRows.forEach(row => {
            const nameCell = row.querySelector("td:nth-child(2)");
            const link = nameCell ? nameCell.querySelector("a") : null;
            const nameText = link ? link.textContent.toLowerCase() : "";

            if (nameText.includes(searchText)) {
                highlightMatch(link, searchText);
                matched.push(row);
            } else {
                resetHighlight(row);
                unmatched.push(row);
            }
        });

        if (matched.length === 0) {
            noResultMsg.style.display = "inline";
        } else {
            noResultMsg.style.display = "none";
        }

        // Append matched rows first, then unmatched rows
        matched.forEach(row => tableBody.appendChild(row));
        unmatched.forEach(row => tableBody.appendChild(row));
    });

    // Highlight matching substring inside the <a> element
    function highlightMatch(linkElement, searchText) {
        if (!linkElement) return;
        const text = linkElement.textContent;
        const regex = new RegExp(`(${escapeRegExp(searchText)})`, "gi");
        const highlighted = text.replace(regex, '<mark>$1</mark>');
        linkElement.innerHTML = highlighted;
    }

    // Reset highlight (remove <mark>) for entire row's name cell <a>
    function resetHighlight(row) {
        const nameCell = row.querySelector("td:nth-child(2)");
        if (!nameCell) return;
        const linkElement = nameCell.querySelector("a");
        if (!linkElement) return;

        // Replace innerHTML of link with plain text (removing <mark>)
        linkElement.innerHTML = linkElement.textContent;
    }

    // Escape special regex chars in search string
    function escapeRegExp(string) {
        return string.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    }

    // Delete and Edit functionality (unchanged)
    const deleteButtons = document.querySelectorAll(".delete-btn");
    deleteButtons.forEach(btn => {
        btn.addEventListener("click", () => {
            const id = btn.dataset.id;
            if (confirm("Are you sure you want to delete this product?")) {
                window.location.href = `delete_product.php?id=${id}`;
            }
        });
    });

    const editButtons = document.querySelectorAll(".edit-btn");
    editButtons.forEach(btn => {
        btn.addEventListener("click", () => {
            const id = btn.dataset.id;
            window.location.href = `edit_product.php?id=${id}`;
        });
    });
});
