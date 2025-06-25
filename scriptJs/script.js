document.addEventListener("DOMContentLoaded", function () {
    const tables = document.querySelectorAll("table");

    tables.forEach((table) => {
        const ths = table.querySelectorAll("th");
        const selectedCols = new Set();

        ths.forEach((th, colIndex) => {
            th.setAttribute("data-col", colIndex);

            th.addEventListener("click", function () {
                const isSelected = selectedCols.has(colIndex);

                if (isSelected) {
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

        // Assigne aussi les index aux <td>
        const rows = table.querySelectorAll("tbody tr");
        rows.forEach(row => {
            const cells = row.querySelectorAll("td");
            cells.forEach((cell, index) => {
                cell.setAttribute("data-col", index);
            });
        });
    });

    // Bouton de téléchargement
    const downloadButton = document.getElementById("downloadBtn");
    if (downloadButton) {
        downloadButton.addEventListener("click", function () {
            const colonnesExclues = new Set();
            const ths = document.querySelectorAll("th.selected");
            ths.forEach(th => {
                colonnesExclues.add(th.textContent.trim());
            });

            document.getElementById("colonnes_exclues").value = JSON.stringify([...colonnesExclues]);
            document.getElementById("joinForm").submit();
        });
    }
});

