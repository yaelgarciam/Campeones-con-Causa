document.addEventListener("DOMContentLoaded", function () {
  fetch('videos.json')
    .then(response => response.json())
    .then(videos => {
      const carrusel = document.getElementById("carrusel-destacados");

      videos.forEach(video => {
        const item = document.createElement("div");
        item.classList.add("item");
        item.innerHTML = `
          <blockquote class="tiktok-embed" cite="${video.url}" data-video-id="${video.videoId}" style="max-width: 325px;" loading="lazy">
            <section></section>
          </blockquote>
        `;
        carrusel.appendChild(item);
      });

      $(carrusel).owlCarousel({
        items: 1,
        margin: 20,
        nav: true,
        loop: true,
        responsive: {
          0: { items: 1 },
          600: { items: 2 },
          1000: { items: 3 }
        }
      });

      const tiktokScript = document.createElement('script');
      tiktokScript.src = "https://www.tiktok.com/embed.js";
      tiktokScript.async = true;
      document.body.appendChild(tiktokScript);
    })
    .catch(error => console.error("Error al cargar videos:", error));
});
