"use strict";

(() => {
    const UTM_SOURCE = "bitcoindata.science";
    const currentHost = location.hostname.replace(/^www\./, "");

    function addUtmSource(event) {
        if (event.type === "auxclick" && event.button !== 1) return;

        const target = event.target instanceof Element ? event.target : event.target?.parentElement;
        const link = target?.closest("a[href]");
        if (!link || link.hasAttribute("data-no-utm") || link.hasAttribute("download")) return;

        let url;
        try {
            url = new URL(link.href);
        } catch {
            return;
        }

        if (url.protocol !== "http:" && url.protocol !== "https:") return;

        const linkHost = url.hostname.replace(/^www\./, "");
        if (linkHost === currentHost || linkHost.endsWith("." + currentHost)) return;

        if (!url.searchParams.has("utm_source")) {
            url.searchParams.set("utm_source", UTM_SOURCE);
            link.href = url.toString();
        }
    }

    document.addEventListener("click", addUtmSource, true);
    document.addEventListener("auxclick", addUtmSource, true);
    document.addEventListener("contextmenu", addUtmSource, true);
})();
