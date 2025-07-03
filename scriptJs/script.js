document.addEventListener("DOMContentLoaded", function () {
    const tables = document.querySelectorAll("table");

    tables.forEach((table) => {
        const ths = table.querySelectorAll("th");
        const selectedCols = new Set();

        ths.forEach((th, colIndex) => {
            th.setAttribute("data-col", colIndex);

            th.addEventListener("click", function () {
                if (selectedCols.has(colIndex)) {
                    selectedCols.delete(colIndex);
                    th.classList.remove("selected");
                    th.style.backgroundColor = "";
                    th.style.color = "";

                    table.querySelectorAll(`td[data-col="${colIndex}"]`).forEach(td => {
                        td.style.backgroundColor = "";
                        td.style.color = "";
                    });
                } else {
                    selectedCols.add(colIndex);
                    th.classList.add("selected");
                    th.style.backgroundColor = "#f99";
                    th.style.color = "#900";

                    table.querySelectorAll(`td[data-col="${colIndex}"]`).forEach(td => {
                        td.style.backgroundColor = "#fdd";
                        td.style.color = "#900";
                    });
                }
            });
        });

        const rows = table.querySelectorAll("tr:not(:first-child)");
        rows.forEach(row => {
            const cells = row.querySelectorAll("td");
            cells.forEach((cell, index) => {
                cell.setAttribute("data-col", index);
            });
        });
    });

    const downloadButton = document.getElementById("downloadBtn");
    if (downloadButton) {
        downloadButton.addEventListener("click", function () {
            const colonnesExclues = new Set();
            document.querySelectorAll("th.selected").forEach(th => {
                colonnesExclues.add(th.textContent.trim());
            });

            const hiddenInput = document.getElementById("colonnes_exclues");
            if (hiddenInput) {
                hiddenInput.value = JSON.stringify([...colonnesExclues]);
            }

            const form = document.getElementById("joinForm");
            if (form) {
                form.submit();
            }
        });
    }
});
