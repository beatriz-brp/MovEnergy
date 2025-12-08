console.log("JavaScript carregado!");

// Teste se a biblioteca está disponível
if (typeof Html5Qrcode !== 'undefined') {
  console.log("Biblioteca Html5Qrcode carregada com sucesso!");
} else {
  console.error("ERRO: Biblioteca Html5Qrcode NÃO foi carregada!");
}

class QRScanner {
  constructor() {
    console.log("QRScanner construtor iniciado");
    this.startButton = document.getElementById("start-camera");
    this.readerElement = document.getElementById("reader");
    this.resultElement = document.getElementById("result");
    this.html5QrCode = null;
    this.isScanning = false;
    
    this.init();
  }

  init() {
    this.startButton.addEventListener("click", () => {
      this.toggleScanner();
    });
  }

  async toggleScanner() {
    if (this.isScanning) {
      await this.stopScanner();
    } else {
      await this.startScanner();
    }
  }

  async startScanner() {
    this.startButton.disabled = true;
    this.startButton.innerHTML = '<div class="loading"></div>Carregando...';
    this.readerElement.classList.add('active');
    this.updateResult("Inicializando câmera...", "waiting");

    try {
      const cameras = await Html5Qrcode.getCameras();
      if (cameras.length === 0) throw new Error("Nenhuma câmera encontrada");

      const preferredCamera = cameras.find(c =>
        c.label.toLowerCase().includes("back") ||
        c.label.toLowerCase().includes("environment")
      ) || cameras[0];

      this.html5QrCode = new Html5Qrcode("reader");

      await this.html5QrCode.start(
        preferredCamera.id,
        { fps: 10, qrbox: { width: 250, height: 250 } },
        (decodedText) => this.onScanSuccess(decodedText)
      );

      this.isScanning = true;
      this.startButton.innerHTML = 'Parar Scanner';
      this.startButton.disabled = false;
      this.updateResult("Escaneando... Aponte para o QR Code", "waiting");

    } catch (error) {
      console.error("Erro ao iniciar scanner:", error);
      this.updateResult("Erro ao acessar a câmera.", "error");
      this.startButton.innerHTML = 'Iniciar Scanner';
      this.startButton.disabled = false;
    }
  }

  async stopScanner() {
    if (this.html5QrCode && this.isScanning) {
      await this.html5QrCode.stop();
      this.html5QrCode.clear();
    }

    this.isScanning = false;
    this.startButton.innerHTML = 'Iniciar Scanner';
    this.startButton.disabled = false;
    this.readerElement.classList.remove('active');
    this.updateResult("Scanner parado", "waiting");
  }

  onScanSuccess(decodedText) {
    console.log("QRCode lido:", decodedText);

    this.updateResult("Código lido!", "success");

    let params = "";

    try {
        // Se o QR Code contém URL com parâmetros
        const url = new URL(decodedText);
        params = url.search; // pega ?tipo=bike&equipamento=1
    } catch (e) {
        // Se não for URL, envia como texto comum
        params = "?code=" + encodeURIComponent(decodedText);
    }

    // Redireciona para timer.php com os parâmetros extraídos
    setTimeout(() => {
        window.location.href = "timer.php" + params;
    }, 800);

    this.stopScanner();
  }

  updateResult(message, type) {
    this.resultElement.className = type;
    this.resultElement.textContent = message;
  }
}

// Inicializa scanner quando DOM carregar
document.addEventListener("DOMContentLoaded", () => {
  new QRScanner();
});

