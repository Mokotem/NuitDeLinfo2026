const timerElement = document.getElementById('timer');
const fin = timerElement.dataset.tempsrestant * 1000;
const pad = element => String(element).padStart(2, '0');
function oneTick(){
    const timeLeft = Math.max(0, Math.round((fin - Date.now()) / 1000));
    timerElement.textContent = `${pad(Math.floor(timeLeft / 3600))}:${pad(Math.floor(timeLeft % 3600 / 60))}:${pad(timeLeft % 60)}`;
    return timeLeft;

}

oneTick();
const tick = setInterval(() => {
    if (oneTick() === 0)
    {
        clearInterval(tick);
    }
}, 200);