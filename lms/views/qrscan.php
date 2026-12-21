
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Smart QR Scanner</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f3f6fb;
    color: #172033;
    min-height: 100vh;
}

/* HEADER */

.header {
    background: #ffffff;
    padding: 18px 6%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-bottom: 1px solid #e8edf4;
}

.logo {
    font-size: 21px;
    font-weight: 800;
    color: #2563eb;
}

.status {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    color: #64748b;
}

.status-dot {
    width: 9px;
    height: 9px;
    border-radius: 50%;
    background: #94a3b8;
}

.status.active .status-dot {
    background: #16a34a;
    box-shadow: 0 0 8px #16a34a;
}

/* MAIN */

.container {
    width: 100%;
    max-width: 1050px;
    margin: 35px auto;
    padding: 0 18px;
}

.heading {
    text-align: center;
    margin-bottom: 25px;
}

.heading h1 {
    font-size: 30px;
    margin-bottom: 8px;
}

.heading p {
    color: #64748b;
    font-size: 14px;
}

/* GRID */

.scanner-grid {
    display: grid;
    grid-template-columns: 1.15fr 0.85fr;
    gap: 22px;
}

/* CARD */

.card {
    background: #fff;
    border-radius: 18px;
    padding: 22px;
    border: 1px solid #e7edf5;
    box-shadow: 0 8px 30px rgba(15, 23, 42, 0.04);
}

.card-title {
    font-size: 17px;
    font-weight: 700;
    margin-bottom: 17px;
}

/* CAMERA */

.camera-box {
    position: relative;
    width: 100%;
    aspect-ratio: 4 / 3;
    background: #101827;
    border-radius: 14px;
    overflow: hidden;
}

#qr-video {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.camera-overlay {
    position: absolute;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    pointer-events: none;
}

.scan-frame {
    width: min(65%, 240px);
    aspect-ratio: 1;
    border: 2px solid #22c55e;
    border-radius: 18px;
    position: relative;
    box-shadow: 0 0 0 999px rgba(0,0,0,.23);
}

.scan-line {
    position: absolute;
    left: 0;
    right: 0;
    height: 2px;
    background: #22c55e;
    box-shadow: 0 0 12px #22c55e;
    animation: scan 2s infinite ease-in-out;
}

@keyframes scan {
    0%, 100% { top: 0; }
    50% { top: 100%; }
}

.camera-placeholder {
    position: absolute;
    inset: 0;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    color: white;
    gap: 12px;
    background: #101827;
    text-align: center;
    padding: 20px;
}

.camera-placeholder span {
    font-size: 42px;
}

.camera-placeholder p {
    font-size: 13px;
    color: #cbd5e1;
}

.hidden {
    display: none !important;
}

/* CAMERA CONTROLS */

.camera-controls {
    display: flex;
    gap: 10px;
    margin-top: 17px;
}

.btn {
    border: none;
    border-radius: 10px;
    padding: 13px 16px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: .2s;
}

.btn:disabled {
    opacity: .45;
    cursor: not-allowed;
}

.btn-primary {
    background: #2563eb;
    color: white;
    flex: 1;
}

.btn-primary:hover {
    background: #1d4ed8;
}

.btn-light {
    background: #eef2ff;
    color: #334155;
}

.btn-light:hover {
    background: #e0e7ff;
}

.btn-danger {
    background: #fee2e2;
    color: #dc2626;
}

/* SCAN STATUS */

.scan-hint {
    text-align: center;
    font-size: 13px;
    color: #64748b;
    margin-top: 14px;
}

/* RESULT */

.result-box {
    background: #f8fafc;
    border: 1px solid #e5eaf1;
    border-radius: 12px;
    padding: 17px;
    min-height: 130px;
}

.result-label {
    color: #64748b;
    font-size: 12px;
    font-weight: 700;
    margin-bottom: 10px;
    text-transform: uppercase;
}

.result-value {
    font-size: 15px;
    font-weight: 600;
    color: #172033;
    word-break: break-all;
    line-height: 1.6;
}

.empty-result {
    color: #94a3b8;
    font-size: 14px;
    font-weight: 400;
}

/* RESULT ACTIONS */

.result-actions {
    display: flex;
    gap: 10px;
    margin-top: 15px;
}

.result-actions button {
    flex: 1;
}

/* INFO */

.info-box {
    background: #eff6ff;
    padding: 15px;
    border-radius: 12px;
    margin-top: 20px;
    font-size: 13px;
    color: #1e40af;
    line-height: 1.7;
}

/* FOOTER */

.footer {
    text-align: center;
    color: #94a3b8;
    font-size: 12px;
    padding: 25px;
}

/* MOBILE */

@media(max-width: 750px) {

    .scanner-grid {
        grid-template-columns: 1fr;
    }

    .container {
        margin: 22px auto;
    }

    .heading h1 {
        font-size: 24px;
    }

    .card {
        padding: 16px;
    }

    .camera-controls {
        flex-wrap: wrap;
    }

    .camera-controls button {
        min-width: 42%;
    }

    .header {
        padding: 16px 18px;
    }
}

@media(max-width: 380px) {
    .camera-controls button {
        font-size: 12px;
        padding: 12px 8px;
    }
}
</style>
</head>

<body>

<header class="header">

    <div class="logo">QR SCANNER</div>

    <div class="status" id="cameraStatus">
        <span class="status-dot"></span>
        <span id="statusText">Camera Offline</span>
    </div>

</header>


<main class="container">

    <div class="heading">
        <h1>Smart QR Scanner</h1>
        <p>Position your QR code inside the scanning frame</p>
    </div>


    <div class="scanner-grid">

        <!-- CAMERA SECTION -->

        <section class="card">

            <div class="card-title">Camera Scanner</div>

            <div class="camera-box">

                <video id="qr-video" muted playsinline></video>

                <div class="camera-placeholder" id="placeholder">
                    <span>📷</span>
                    <strong>Camera not started</strong>
                    <p>Click Start Scanner to activate your camera.</p>
                </div>

                <div class="camera-overlay hidden" id="overlay">
                    <div class="scan-frame">
                        <div class="scan-line"></div>
                    </div>
                </div>

            </div>


            <div class="camera-controls">

                <button class="btn btn-primary" id="startBtn">
                    Start Scanner
                </button>

                <button class="btn btn-danger" id="stopBtn" disabled>
                    Stop
                </button>

                <button class="btn btn-light" id="switchBtn" disabled>
                    Switch Camera
                </button>

                <button class="btn btn-light" id="torchBtn" disabled>
                    Flashlight
                </button>

            </div>


            <p class="scan-hint" id="scanHint">
                Camera is waiting to start.
            </p>

        </section>


        <!-- RESULT SECTION -->

        <section class="card">

            <div class="card-title">Scan Result</div>

            <div class="result-box">

                <div class="result-label">QR Code Data</div>

                <div class="result-value empty-result" id="qrResult">
                    No QR code detected yet.
                </div>

            </div>


            <div class="result-actions">

                <button class="btn btn-light" id="copyBtn" disabled>
                    Copy Result
                </button>

                <button class="btn btn-primary" id="resetBtn">
                    Scan Again
                </button>

            </div>


            <div class="info-box">
                <strong>Scanning Instructions</strong><br>
                1. Allow camera permission.<br>
                2. Keep QR code inside the green frame.<br>
                3. Hold your device steady.<br>
                4. QR data will appear automatically.
            </div>

        </section>

    </div>

</main>


<footer class="footer">
    Smart QR Scanner | Powered by JavaScript
</footer>


<script type="module">

import QrScanner from
'https://cdn.jsdelivr.net/npm/qr-scanner@1.4.2/qr-scanner.min.js';


const video = document.getElementById("qr-video");

const startBtn = document.getElementById("startBtn");
const stopBtn = document.getElementById("stopBtn");
const switchBtn = document.getElementById("switchBtn");
const torchBtn = document.getElementById("torchBtn");
const copyBtn = document.getElementById("copyBtn");
const resetBtn = document.getElementById("resetBtn");

const placeholder = document.getElementById("placeholder");
const overlay = document.getElementById("overlay");

const qrResult = document.getElementById("qrResult");
const scanHint = document.getElementById("scanHint");

const cameraStatus = document.getElementById("cameraStatus");
const statusText = document.getElementById("statusText");

let scanner = null;
let lastQR = "";
let processing = false;
let cameraStarted = false;


function setStatus(active, message) {

    cameraStatus.classList.toggle("active", active);
    statusText.textContent = message;

}


function displayResult(data) {

    qrResult.textContent = data;
    qrResult.classList.remove("empty-result");

    copyBtn.disabled = false;

    scanHint.textContent = "QR code detected successfully!";

}


async function startScanner() {

    if (cameraStarted) return;

    startBtn.disabled = true;
    scanHint.textContent = "Starting camera...";

    try {

        if (!scanner) {

            scanner = new QrScanner(
                video,
                result => {

                    if (processing) return;

                    const data = typeof result === "string"
                        ? result
                        : result.data;

                    if (!data || data === lastQR) return;

                    lastQR = data;

                    // Capture immediately
                    displayResult(data);

                    // Optional: Send to PHP API
                    // handleQR(data);

                },
                {
                    preferredCamera: "environment",
                    maxScansPerSecond: 15,
                    highlightScanRegion: false,
                    highlightCodeOutline: true,
                    returnDetailedScanResult: true
                }
            );

        }

        await scanner.start();

        cameraStarted = true;

        placeholder.classList.add("hidden");
        overlay.classList.remove("hidden");

        startBtn.textContent = "Scanner Running";
        stopBtn.disabled = false;
        switchBtn.disabled = false;

        const capabilities = scanner.$video.srcObject
            ?.getVideoTracks()[0]?.getCapabilities();

        torchBtn.disabled = !capabilities?.torch;

        setStatus(true, "Camera Active");

        scanHint.textContent = "Searching for QR code...";

    } catch (error) {

        console.error(error);

        scanHint.textContent =
            "Camera error: " + error.message;

        setStatus(false, "Camera Error");

        startBtn.disabled = false;

    }

}


async function stopScanner() {

    if (!scanner || !cameraStarted) return;

    scanner.stop();

    cameraStarted = false;

    placeholder.classList.remove("hidden");
    overlay.classList.add("hidden");

    startBtn.disabled = false;
    startBtn.textContent = "Start Scanner";

    stopBtn.disabled = true;
    switchBtn.disabled = true;
    torchBtn.disabled = true;

    setStatus(false, "Camera Offline");

    scanHint.textContent = "Scanner stopped.";

}


async function switchCamera() {

    if (!scanner || !cameraStarted) return;

    try {

        await scanner.setCamera(
            scanner.getActiveCamera() === "environment"
                ? "user"
                : "environment"
        );

    } catch (error) {

        console.error(error);
        scanHint.textContent = "Unable to switch camera.";

    }

}


async function toggleTorch() {

    if (!scanner || !cameraStarted) return;

    try {

        const isOn = await scanner.hasFlash();

        if (isOn) {

            await scanner.turnFlashOff();
            torchBtn.textContent = "Flashlight";

        } else {

            await scanner.turnFlashOn();
            torchBtn.textContent = "Flashlight On";

        }

    } catch (error) {

        console.error(error);

    }

}


async function copyResult() {

    const value = qrResult.textContent;

    if (!value || qrResult.classList.contains("empty-result")) {
        return;
    }

    try {

        await navigator.clipboard.writeText(value);

        copyBtn.textContent = "Copied!";

        setTimeout(() => {
            copyBtn.textContent = "Copy Result";
        }, 1500);

    } catch (error) {

        alert("Unable to copy QR data.");

    }

}


function resetResult() {

    lastQR = "";
    processing = false;

    qrResult.textContent = "No QR code detected yet.";
    qrResult.classList.add("empty-result");

    copyBtn.disabled = true;

    scanHint.textContent = cameraStarted
        ? "Searching for QR code..."
        : "Camera is waiting to start.";

}


startBtn.addEventListener("click", startScanner);
stopBtn.addEventListener("click", stopScanner);
switchBtn.addEventListener("click", switchCamera);
torchBtn.addEventListener("click", toggleTorch);
copyBtn.addEventListener("click", copyResult);
resetBtn.addEventListener("click", resetResult);


window.addEventListener("pagehide", () => {

    if (scanner) {
        scanner.destroy();
        scanner = null;
        cameraStarted = false;
    }

});

</script>

</body>
</html>
