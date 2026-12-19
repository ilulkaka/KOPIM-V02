function easyNumberSeparator(config) {
    config = config || {};

    const obj = {
        selector: config.selector || ".number-separator",
        separator: config.separator || ",",
        decimalSeparator: config.decimalSeparator || ".",
        resultInput: config.resultInput || null,
    };

    function escapeRegExp(str) {
        return str.replace(/[.*+?^${}()|[\]\\]/g, "\\$&");
    }

    function numberSeparator(num) {
        const sepRegex = new RegExp(escapeRegExp(obj.separator), "g");
        let clean = String(num || "").replace(sepRegex, "");

        const parts = clean.split(obj.decimalSeparator);
        let integerPart = parts[0].replace(/[^\d-]/g, "");
        const decimalPart = parts.length > 1 ? obj.decimalSeparator + parts[1].replace(/\D/g, "") : "";
        const rgx = /(\d+)(\d{3})/;

        while (rgx.test(integerPart)) {
            integerPart = integerPart.replace(rgx, "$1" + obj.separator + "$2");
        }

        if (obj.resultInput) {
            const resInput = document.querySelector(obj.resultInput);
            if (resInput) {
                resInput.value = clean.replace(obj.decimalSeparator, ".");
            }
        }

        return integerPart + decimalPart;
    }

    function bindElement(el) {
        if (el.dataset.numberSeparatorBound === "1") {
            return;
        }
        el.dataset.numberSeparatorBound = "1";

        el.addEventListener("input", function (e) {
            e.target.value = numberSeparator(e.target.value);
        });

        if (el.value) {
            el.value = numberSeparator(el.value);
        }
    }

    function listenFields() {
        document.querySelectorAll(obj.selector).forEach(bindElement);
    }

    listenFields();

    if (typeof MutationObserver !== "undefined") {
        const selectorClass = obj.selector.replace(".", "");
        const observer = new MutationObserver(function (mutations) {
            mutations.forEach(function (mutation) {
                mutation.addedNodes.forEach(function (node) {
                    if (node.nodeType !== 1) return;
                    if (node.classList && node.classList.contains(selectorClass)) {
                        bindElement(node);
                    }
                    if (node.querySelectorAll) {
                        node.querySelectorAll(obj.selector).forEach(bindElement);
                    }
                });
            });
        });

        observer.observe(document.body, { childList: true, subtree: true });
    }
}
