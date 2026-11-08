const openBtn = document.getElementById('openModalButton'); 
const closeBtn = document.getElementById('closeModalBtn');
const modal = document.getElementById('videoModal');
const video = document.getElementById('livestream'); // Make sure your <iframe> has id="livestream"

const twitchUrl = "https://twitch.tv";

openBtn.addEventListener('click', () => {
    modal.classList.add('active');
    video.src = twitchUrl; // Injects the link and starts autoplaying
});

function closeModal() {
    modal.classList.remove('active');
    video.src = ""; // Clears the link, which stops the video and resets it to 0
}

closeBtn.addEventListener('click', closeModal);

modal.addEventListener('click', (e) => {
    if (e.target === modal) {
        closeModal();
    }
});
