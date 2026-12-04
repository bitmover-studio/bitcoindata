"use strict";

var usdPrice = 0;
var rates = {};
var symbols = [];
var fiatData = null;
var select = document.getElementById('selEbank');
var fselect = select.options[select.selectedIndex]?.text || select.value;
var inputUSD = document.getElementById("inputUSD");

function getRequestedCurrency() {
	if (!window.location.search) return null;
	const params = new URLSearchParams(window.location.search);
	const paramVal = params.get('f') || params.get('c') || params.get('currency') || window.location.search.substring(3);
	return paramVal ? paramVal.toUpperCase() : null;
}

async function unitConverter(source, valNum) {
	valNum = parseFloat(valNum);
	const selEl = document.getElementById("selEbank");
	fselect = selEl.options[selEl.selectedIndex]?.text || selEl.value;
	var inputBTC = document.getElementById("inputBTC");
	var inputcBTC = document.getElementById("inputcBTC");
	var inputmBTC = document.getElementById("inputmBTC");
	var inputuBTC = document.getElementById("inputuBTC");
	var inputFinney = document.getElementById("inputFinney");
	var inputsat = document.getElementById("inputsat");
	var inputmsat = document.getElementById("inputmsat");
	var inputUSD = document.getElementById("inputUSD");
	var inputEbank = document.getElementById("inputEbank");

	if (source == "inputBTC") {
		inputcBTC.value = parseFloat(valNum * 100);
		inputmBTC.value = parseFloat(valNum * 1000);
		inputuBTC.value = parseFloat(valNum * 1000000);
		inputFinney.value = parseFloat(valNum * 10000000);
		inputsat.value = parseFloat(valNum * 100000000);
		inputmsat.value = parseFloat(valNum * 100000000000).toFixed(0);
		inputUSD.value = parseFloat(valNum * usdPrice).toFixed(2);
		inputEbank.value = parseFloat(valNum * usdPrice * rates[fselect]).toFixed(2);
	}
	if (source == "inputcBTC") {
		inputBTC.value = parseFloat(valNum / 100).toFixed(8).replace(/(\.\d+?)0+\b/gm, "$1");
		inputmBTC.value = parseFloat(valNum * 10);
		inputuBTC.value = parseFloat(valNum * 10000);
		inputFinney.value = parseFloat(valNum * 100000);
		inputsat.value = parseFloat(valNum * 1000000);
		inputmsat.value = parseFloat(valNum * 1000000000).toFixed(0);
		inputUSD.value = parseFloat((valNum * usdPrice / 100).toFixed(2));
		inputEbank.value = parseFloat(valNum * usdPrice * rates[fselect] / 100).toFixed(2);
	}
	if (source == "inputmBTC") {
		inputBTC.value = parseFloat(valNum / 1000);
		inputcBTC.value = parseFloat(valNum / 10);
		inputuBTC.value = parseFloat(valNum * 1000);
		inputFinney.value = parseFloat(valNum * 10000);
		inputsat.value = parseFloat(valNum * 100000);
		inputmsat.value = parseFloat(valNum * 10000000).toFixed(0);
		inputUSD.value = parseFloat((valNum * usdPrice / 1000).toFixed(2));
		inputEbank.value = parseFloat(valNum * usdPrice * rates[fselect] / 1000).toFixed(2);
	}
	if (source == "inputuBTC") {
		inputBTC.value = parseFloat(valNum / 1000000);
		inputcBTC.value = parseFloat(valNum / 10000);
		inputmBTC.value = parseFloat(valNum / 1000);
		inputFinney.value = parseFloat(valNum * 10);
		inputsat.value = parseFloat(valNum * 100);
		inputmsat.value = parseFloat(valNum * 100000).toFixed(0);
		inputUSD.value = parseFloat((valNum * usdPrice / 1000000).toFixed(2));
		inputEbank.value = parseFloat(valNum * usdPrice * rates[fselect] / 1000000).toFixed(2);
	}
	if (source == "inputFinney") {
		inputBTC.value = parseFloat(valNum / 10000000).toFixed(8).replace(/(\.\d+?)0+\b/gm, "$1");
		inputcBTC.value = parseFloat(valNum / 100000);
		inputmBTC.value = parseFloat(valNum / 10000);
		inputuBTC.value = parseFloat(valNum / 10);
		inputsat.value = parseFloat(valNum * 10);
		inputmsat.value = parseFloat(valNum * 10000).toFixed(0);
		inputUSD.value = parseFloat((valNum * usdPrice / 10000000).toFixed(3));
		inputEbank.value = parseFloat(valNum * usdPrice * rates[fselect] / 10000000).toFixed(3);
	}
	if (source == "inputsat") {
		inputBTC.value = parseFloat(valNum / 100000000).toFixed(8).replace(/(\.\d+?)0+\b/gm, "$1");
		inputcBTC.value = parseFloat(valNum / 1000000);
		inputmBTC.value = parseFloat(valNum / 100000);
		inputuBTC.value = parseFloat(valNum / 100);
		inputFinney.value = parseFloat(valNum / 10);
		inputmsat.value = parseFloat(valNum * 1000).toFixed(0);
		inputUSD.value = parseFloat((valNum * usdPrice / 100000000).toFixed(4));
		inputEbank.value = parseFloat(valNum * usdPrice * rates[fselect] / 100000000).toFixed(4);

	}
	if (source == "inputmsat") {
		inputBTC.value = parseFloat(valNum / 100000000000).toFixed(9).replace(/(\.\d+?)0+\b/gm, "$1");
		inputcBTC.value = parseFloat(valNum / 1000000000).toFixed(7).replace(/(\.\d+?)0+\b/gm, "$1");
		inputmBTC.value = parseFloat(valNum / 100000000);
		inputuBTC.value = parseFloat(valNum / 100000);
		inputFinney.value = parseFloat(valNum / 10000);
		inputsat.value = parseFloat(valNum / 1000);
		inputUSD.value = parseFloat((valNum * usdPrice / 1000000000).toFixed(5));
		inputEbank.value = parseFloat(valNum * usdPrice * rates[fselect] / 1000000000).toFixed(5);
	}
	if (source == "inputUSD") {
		inputBTC.value = parseFloat(valNum / usdPrice).toFixed(6);
		inputcBTC.value = parseFloat(valNum / usdPrice * 100).toFixed(6);
		inputmBTC.value = parseFloat(valNum / usdPrice * 1000).toFixed(5);
		inputuBTC.value = parseFloat(valNum / usdPrice * 1000000).toFixed(2);
		inputFinney.value = parseFloat(valNum / usdPrice * 10000000).toFixed(1);
		inputsat.value = parseFloat(valNum / usdPrice * 100000000).toFixed(0);
		inputmsat.value = parseFloat(valNum / usdPrice * 100000000000).toFixed(0);
		inputEbank.value = parseFloat(valNum * rates[fselect]).toFixed(2);
	}

	if (source == "inputEbank") {
		inputBTC.value = parseFloat(valNum / usdPrice / rates[fselect]).toFixed(8);
		inputcBTC.value = parseFloat(valNum / usdPrice / rates[fselect] * 100).toFixed(6);
		inputmBTC.value = parseFloat(valNum / usdPrice / rates[fselect] * 1000).toFixed(5);
		inputuBTC.value = parseFloat(valNum / usdPrice / rates[fselect] * 1000000).toFixed(2);
		inputFinney.value = parseFloat(valNum / usdPrice / rates[fselect] * 10000000).toFixed(1);
		inputsat.value = parseFloat(valNum / usdPrice / rates[fselect] * 100000000).toFixed(0);
		inputmsat.value = parseFloat(valNum / usdPrice / rates[fselect] * 100000000000).toFixed(0);
		inputUSD.value = parseFloat(valNum / rates[fselect]).toFixed(3);
	}

  try {
    if (!fiatData) {
      const response = await fetch('./data/fiat.json');
      fiatData = await response.json();
    }

    const selectElement = document.getElementById("selEbank");
    const currencyCode = selectElement.value;

    // Find the full currency name in the JSON data
    const currencyName = fiatData.currencies[currencyCode];

    // Get the two-letter country code for the flag URL (e.g., "ARS" -> "ar")
    const countryCode = currencyCode.slice(0, 2).toLowerCase();

    if (currencyName) {
      document.getElementById('fcurrency').innerHTML =
        `<span class='me-2'>${currencyName}</span>
         <img alt="${currencyName}" class='mr-2 ml-1' src='https://flagcdn.com/h20/${countryCode}.png' width='26' height='20'>`;
    } else if (currencyCode) {
      document.getElementById('fcurrency').innerHTML = `<span class='me-2'>${currencyCode}</span>`;
    }
  } catch (error) {
    console.error("Failed to load currency data:", error);
  }

}

async function getBtcPrice() {
	try {
		try {
			const response = await fetch('https://api.coingecko.com/api/v3/simple/price?ids=bitcoin&vs_currencies=usd');
			const data = await response.json();
			usdPrice = data.bitcoin.usd;
			document.title = usdPrice.toLocaleString('en-US', { style: 'currency', currency: 'USD', currencyDisplay: 'code' }) + " - Bitcoin Units Converter";
			unitConverter(inputBTC.id, inputBTC.value);
			return usdPrice
		}
		catch (error) {
			console.warn('Coingecko API failed - ' + error)
			const response = await fetch("https://api.binance.com/api/v3/ticker/24hr?symbol=BTCUSDT");
			const data = await response.json();
			usdPrice = parseFloat(data.lastPrice);
			document.title = usdPrice.toLocaleString('en-US', { style: 'currency', currency: 'USD', currencyDisplay: 'code' }) + " - Bitcoin Units Converter";
			unitConverter(inputBTC.id, inputBTC.value);
			return usdPrice;
		}
	}
	catch (error) {
		console.warn(error)
	}
};

const initialCurrency = getRequestedCurrency();
if (initialCurrency && Array.from(select.options).some(opt => opt.value === initialCurrency)) {
	select.value = initialCurrency;
} else {
	select.value = "EUR";
}

async function getRates() {
	try {
		const response = await fetch('https://bitcoindata.science/api/rates.json');
		let rawrates = await response.json();
		for (var key in rawrates) {
			rates[key.slice(3)] = rawrates[key];
		}
		delete rates.BTC

		// Feeding data to accordion (if elements exist) //
		let nFiat = document.getElementById("nfiat");
		let listSymbols = document.getElementById("listSymbols");
		if (nFiat) nFiat.innerText = Object.keys(rates).length;
		if (listSymbols) listSymbols.innerHTML = Object.keys(rates).join(", ");
		symbols = Object.keys(rates);

		// Feeding data to select //
		let selectOptions = document.getElementById("selEbank");
		selectOptions.innerHTML = `
			<option disabled>Choose one..</option>
			${symbols.map(i => `
			<option>${i}</option>`).join('')}
	 	`
		const requestedCurrency = getRequestedCurrency();
		selectOptions.value = (requestedCurrency && rates[requestedCurrency]) ? requestedCurrency : "EUR";

		unitConverter(inputBTC.id, inputBTC.value);
		return rates;
	}
	catch (error) {
		console.warn(error)
	};
}

function handleClick(event) {
	const selEl = document.getElementById("selEbank");
	let fselect = selEl.options[selEl.selectedIndex]?.text || selEl.value;
	const usdVal = parseFloat(document.getElementById("inputUSD").value);
	if (!isNaN(usdVal) && rates[fselect] !== undefined) {
		document.getElementById('inputEbank').value = (usdVal * parseFloat(rates[fselect])).toFixed(2);
	}
}
select.addEventListener('click', handleClick);


getBtcPrice();
getRates()
handleClick();
setInterval(async () => {
	try {
		await getBtcPrice();
	} catch (error) {
		console.error(error);
	}
}, 30000);

document.title = usdPrice.toLocaleString('en-US', { style: 'currency', currency: 'USD', currencyDisplay: 'code' }) + " - Bitcoin Units Converter"

// Tooltips
const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]')
const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl))