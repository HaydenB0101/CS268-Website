const openBtn = document.getElementById('openModalButton'); 
const closeBtn = document.getElementById('closeModalBtn');
const modal = document.getElementById('videoModal');
const video = document.getElementById('livestream');

const twitchUrl = "https://twitch.tv";

openBtn.addEventListener('click', () => {
    modal.classList.add('active');
    video.src = twitchUrl;
});

function closeModal() {
    modal.classList.remove('active');
    video.src = "";
}

closeBtn.addEventListener('click', closeModal);

modal.addEventListener('click', (e) => {
    if (e.target === modal) {
        closeModal();
    }
});
