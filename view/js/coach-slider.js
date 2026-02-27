// Slider coachs - TP1
// Affiche 3 coachs à la fois parmi 5

const cards = document.querySelectorAll('.coach-card');
let index = 0;
const visible = 3;

function showCards() {
  cards.forEach(card => card.classList.add('hidden'));

  for (let i = index; i < index + visible; i++) {
    if (cards[i]) {
      cards[i].classList.remove('hidden');
    }
  }
}

document.getElementById('nextBtn')?.addEventListener('click', () => {
  if (index + visible < cards.length) {
    index++;
    showCards();
  }
});

document.getElementById('prevBtn')?.addEventListener('click', () => {
  if (index > 0) {
    index--;
    showCards();
  }
});

// Initialisation
showCards();