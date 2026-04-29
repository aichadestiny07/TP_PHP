/**
 * Lecteur de codes-barres - QuaggaJS
 * Intégration pour la lecture de codes-barres via caméra
 */

// Variable globale pour stocker le résultat du scan
let lastScannedCode = null;

/**
 * Initialise le lecteur de codes-barres
 * @param {string} videoSelector - Sélecteur du conteneur vidéo
 * @param {function} onDetected - Fonction appelée quand un code est détecté
 */
function initializeBarcodeScan(videoSelector, onDetected) {
    // Note: Vous devez ajouter la bibliothèque QuaggaJS dans votre fichier HTML
    // <script src="https://cdn.jsdelivr.net/npm/@ericblade/quagga2/dist/quagga.min.js"></script>
    
    if (typeof Quagga === 'undefined') {
        console.error('QuaggaJS library not loaded');
        return;
    }
    
    Quagga.init({
        inputStream: {
            name: "Live",
            type: "LiveStream",
            target: document.querySelector(videoSelector),
            constraints: {
                width: { min: 640 },
                height: { min: 480 },
                facingMode: "environment"
            }
        },
        decoder: {
            readers: [
                "ean_reader",
                "ean_8_reader",
                "code_128_reader",
                "code_39_reader",
                "upc_reader"
            ]
        }
    }, function (err) {
        if (err) {
            console.error("Initialization error:", err);
            return;
        }
        Quagga.start();
    });
    
    Quagga.onDetected(function (result) {
        if (result.codeResult.code) {
            lastScannedCode = result.codeResult.code;
            if (onDetected) {
                onDetected(result.codeResult.code);
            }
        }
    });
}

/**
 * Arrête le lecteur de codes-barres
 */
function stopBarcodeScan() {
    if (typeof Quagga !== 'undefined') {
        Quagga.stop();
    }
}

/**
 * Récupère le dernier code scanné
 * @returns {string|null}
 */
function getLastScannedCode() {
    return lastScannedCode;
}

/**
 * Réinitialise le dernier code scanné
 */
function resetLastScannedCode() {
    lastScannedCode = null;
}

/**
 * Envoie un code-barres au serveur via AJAX
 * @param {string} codeBarre
 * @param {string} url
 * @param {function} callback
 */
function sendBarcodeToServer(codeBarre, url, callback) {
    fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            code_barre: codeBarre
        })
    })
    .then(response => response.json())
    .then(data => {
        if (callback) {
            callback(data);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        if (callback) {
            callback({ success: false, message: error.message });
        }
    });
}
