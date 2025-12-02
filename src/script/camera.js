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
    
    console.log("Botão encontrado:", this.startButton);
    console.log("Reader encontrado:", this.readerElement);
    console.log("Result encontrado:", this.resultElement);
    
    this.init();
  }

  init() {
    console.log("Init chamado");
    this.startButton.addEventListener("click", () => {
      console.log("Botão clicado!");
      this.toggleScanner();
    });
    this.setupAnimations();
  }

  setupAnimations() {
    const elements = document.querySelectorAll('.scanner-container > *');
    elements.forEach((el, index) => {
      el.style.animationDelay = `${0.1 * index}s`;
    });
  }

  async toggleScanner() {
    console.log("toggleScanner chamado, isScanning:", this.isScanning);
    if (this.isScanning) {
      await this.stopScanner();
    } else {
      await this.startScanner();
    }
  }

  async startScanner() {
    console.log("startScanner iniciado");
    this.startButton.disabled = true;
    this.startButton.innerHTML = '<div class="loading"></div>Carregando...';
    this.readerElement.classList.add('active');
    this.updateResult("Inicializando câmera...", "waiting");

    try {
      console.log("Buscando câmeras...");
      const cameras = await Html5Qrcode.getCameras();
      console.log("Câmeras encontradas:", cameras);
      
      if (cameras.length === 0) {
        throw new Error("Nenhuma câmera encontrada");
      }

      const preferredCamera = cameras.find(camera => 
        camera.label.toLowerCase().includes('back') || 
        camera.label.toLowerCase().includes('environment')
      ) || cameras[0];

      console.log("Câmera selecionada:", preferredCamera);

      this.html5QrCode = new Html5Qrcode("reader");

      const config = {
        fps: 10,
        qrbox: { width: 250, height: 250 },
        aspectRatio: 1.0
      };

      console.log("Iniciando scanner...");
      await this.html5QrCode.start(
        preferredCamera.id,
        config,
        (decodedText) => this.onScanSuccess(decodedText),
        (errorMessage) => {
          // Silenciar erros contínuos de scan
        }
      );

      this.isScanning = true;
      this.startButton.innerHTML = 'Parar Scanner';
      this.startButton.disabled = false;
      this.updateResult("Escaneando... Aponte para o QR Code", "waiting");
      console.log("Scanner iniciado com sucesso!");

    } catch (error) {
      console.error("Erro ao iniciar scanner:", error);
      this.updateResult(`Erro: ${error.message}. Verifique as permissões da câmera.`, "error");
      this.startButton.innerHTML = 'Iniciar Scanner';
      this.startButton.disabled = false;
      this.readerElement.classList.remove('active');
    }
  }

  async stopScanner() {
    if (this.html5QrCode && this.isScanning) {
      try {
        await this.html5QrCode.stop();
        this.html5QrCode.clear();
        this.html5QrCode = null;
      } catch (error) {
        console.error("Erro ao parar scanner:", error);
      }
    }

    this.isScanning = false;
    this.startButton.innerHTML = 'Iniciar Scanner';
    this.startButton.disabled = false;
    this.readerElement.classList.remove('active');
    this.updateResult("Scanner parado", "waiting");
  }

  onScanSuccess(decodedText) {
    this.updateResult(`QR Code detectado: ${decodedText}`, "success");

    if (this.isValidUrl(decodedText)) {
      setTimeout(() => {
        this.updateResult("Redirecionando...", "success");
        setTimeout(() => {
          window.location.href = decodedText;
        }, 1000);
      }, 1500);
    } else {
      setTimeout(() => {
        this.stopScanner();
      }, 3000);
    }
  }

  isValidUrl(string) {
    try {
      new URL(string);
      return string.startsWith("http://") || string.startsWith("https://");
    } catch (_) {
      return false;
    }
  }

  updateResult(message, type) {
    this.resultElement.className = type;
    this.resultElement.textContent = message;
  }
}

document.addEventListener("DOMContentLoaded", () => {
  console.log("DOM carregado, criando QRScanner...");
  new QRScanner();
});

document.querySelector('.hamburger')?.addEventListener('click', function() {
  this.classList.toggle('open');
  document.querySelector('.nav').classList.toggle('active');
});