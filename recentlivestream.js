const openBtn = document.getElementById('openModalBtn');
const closeBtn = document.getElementById('closeModalBtn');
const modal = document.getElementById('videoModal');
const video = document.getElementById('promoVideo');

openBtn.addEventListener('click', () => {
  modal.classList.add('active');
  video.play();
});

function closeModal() {
  modal.classList.remove('active');
  video.pause();
  video.currentTime = 0;
}

closeBtn.addEventListener('click', closeModal);

modal.addEventListener('click' (e) => {
  if (e.target === modal) {
    closeModal();
  }
});
