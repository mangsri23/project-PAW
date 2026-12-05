
document.addEventListener("DOMContentLoaded", function () {
    
    // 1. ELEMENT HTML
    const sidebar = document.getElementById("sidebar");
    const menuToggle = document.getElementById("menuToggle");
    const sidebarBackdrop = document.getElementById("sidebarBackdrop");

    const returnForm = document.getElementById("returnForm");
    const returnDate = document.getElementById("return-date");
    const dateError = document.getElementById("dateError");

    const conditionSelects = document.querySelectorAll(".condition-select");

    const fineHelper = document.getElementById("fineHelper");
    const fineDetails = document.getElementById("fineDetails");

    const lateDaysElement = document.getElementById("lateDays");
    const lateFineElement = document.getElementById("lateFine");
    const damageFineElement = document.getElementById("damageFine");
    const totalFineElement = document.getElementById("totalFine");

    const successMessage = document.getElementById("successMessage");
    const backButton = document.getElementById("backButton");

   
    // 2. KONFIGURASI DENDA
    const dueDate = new Date(2025, 10, 13);
    const lateRate = 15000;

    const formatRupiah = (number) => {
        return new Intl.NumberFormat("id-ID", {
            style: "currency",
            currency: "IDR",
            maximumFractionDigits: 0
        }).format(number);
    };

  
    // 3. SIDEBAR MOBILE
    function openSidebar() {
        sidebar.classList.add("sidebar-open");
        sidebarBackdrop.hidden = false;
        menuToggle.setAttribute("aria-expanded", "true");
    }

    function closeSidebar() {
        sidebar.classList.remove("sidebar-open");
        sidebarBackdrop.hidden = true;
        menuToggle.setAttribute("aria-expanded", "false");
    }

    menuToggle.addEventListener("click", function () {
        if (sidebar.classList.contains("sidebar-open")) {
            closeSidebar();
        } else {
            openSidebar();
        }
    });

    sidebarBackdrop.addEventListener("click", closeSidebar);

    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape") {
            closeSidebar();
        }
    });

    // 4. PILIHAN KONDISI BARANG
    conditionSelects.forEach(function (select) {
        select.addEventListener("change", function () {
            const itemRow = select.closest(".item-row");
            const damageField = itemRow.querySelector(".damage-field");
            const rowError = itemRow.querySelector(".row-error");

            const isDamaged = select.value === "damaged";

            damageField.hidden = !isDamaged;
            rowError.hidden = true;

            select.classList.remove("field-error");
            select.setAttribute("aria-invalid", "false");

            calculateFine();
        });
    });


    // 5. HITUNG ESTIMASI DENDA
    function calculateFine() {
        const selectedDate = returnDate.value;

        const allConditionsSelected = Array.from(conditionSelects).every(
            function (select) {
                return select.value !== "";
            }
        );

        if (!selectedDate || !allConditionsSelected) {
            fineHelper.hidden = false;
            fineDetails.hidden = true;
            return;
        }

        const returnDateValue = new Date(selectedDate + "T00:00:00");

        // Hitung keterlambatan
        const difference = returnDateValue.getTime() - dueDate.getTime();

        const lateDays = Math.max(
            0,
            Math.ceil(difference / (1000 * 60 * 60 * 24))
        );

        const lateFine = lateDays * lateRate;

        // Hitung denda kerusakan
        let damageFine = 0;

        conditionSelects.forEach(function (select) {
            if (select.value === "damaged") {
                const price = Number(select.dataset.price);
                const quantity = Number(select.dataset.quantity);

                // Simulasi denda kerusakan: 2 kali harga barang
                damageFine += price * quantity * 2;
            }
        });

        const totalFine = lateFine + damageFine;

        // Tampilkan hasil
        lateDaysElement.textContent = lateDays + " hari";
        lateFineElement.textContent = formatRupiah(lateFine);
        damageFineElement.textContent = formatRupiah(damageFine);
        totalFineElement.textContent = formatRupiah(totalFine);

        fineHelper.hidden = true;
        fineDetails.hidden = false;
    }

    returnDate.addEventListener("change", function () {
        dateError.hidden = true;
        returnDate.classList.remove("field-error");
        returnDate.setAttribute("aria-invalid", "false");

        calculateFine();
    });


    // 6. VALIDASI FORM PENGEMBALIAN
    returnForm.addEventListener("submit", function (event) {
        event.preventDefault();

        let isValid = true;
        let firstError = null;

        // Validasi tanggal
        if (!returnDate.value) {
            dateError.hidden = false;
            returnDate.classList.add("field-error");
            returnDate.setAttribute("aria-invalid", "true");

            isValid = false;
            firstError = returnDate;
        } else {
            dateError.hidden = true;
            returnDate.classList.remove("field-error");
            returnDate.setAttribute("aria-invalid", "false");
        }

        // Validasi kondisi setiap barang
        conditionSelects.forEach(function (select) {
            const itemRow = select.closest(".item-row");
            const rowError = itemRow.querySelector(".row-error");

            if (!select.value) {
                rowError.hidden = false;
                select.classList.add("field-error");
                select.setAttribute("aria-invalid", "true");

                isValid = false;

                if (!firstError) {
                    firstError = select;
                }
            } else {
                rowError.hidden = true;
                select.classList.remove("field-error");
                select.setAttribute("aria-invalid", "false");
            }
        });

        // Jika ada data yang belum lengkap
        if (!isValid) {
            firstError.focus();

            firstError.scrollIntoView({
                behavior: "smooth",
                block: "center"
            });

            return;
        }

        // Hitung ulang denda
        calculateFine();

        // Tampilkan pesan berhasil
        successMessage.hidden = false;

        successMessage.scrollIntoView({
            behavior: "smooth",
            block: "center"
        });

        // Sembunyikan pesan setelah 5 detik
        setTimeout(function () {
            successMessage.hidden = true;
        }, 5000);
    });

  
    // 7. TOMBOL KEMBALI

    backButton.addEventListener("click", function () {
        window.scrollTo({
            top: 0,
            behavior: "smooth"
        });
    });


    // 8. KONDISI AWAL
    closeSidebar();
    calculateFine();
});
