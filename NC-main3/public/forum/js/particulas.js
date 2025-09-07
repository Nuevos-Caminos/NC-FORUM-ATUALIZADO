particlesJS('particles-js', {
  "particles": {
    "number": {
      "value": 80,
      "density": {
        "enable": true,
        "value_area": 800
      }
    },
    "shape": {
      "type": "image",
      "image": {
        "src": "img/aviao.png", // Caminho da sua imagem de avião
        "width": 10, // largura da imagem
        "height": 10 // altura da imagem
      }
    },
    "opacity": {
      "value": 0.8,
      "random": true
    },
    "size": {
      "value": 14,
      "random": true
    },
    "move": {
      "enable": true,
      "speed": 2,
      "direction": "none",
      "random": true,
      "straight": false,
      "out_mode": "out",
      "bounce": false
    }
  },
  "interactivity": {
    "detect_on": "canvas",
    "events": {
      "onhover": {
        "enable": true,
        "mode": "grab"
      },
      "onclick": {
        "enable": true,
        "mode": "push"
      },
      "resize": true
    }
  }
});
