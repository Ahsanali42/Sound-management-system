
  document.addEventListener("DOMContentLoaded", () => {
    const waveforms = {};

    document.querySelectorAll(".waveform").forEach((waveformDiv) => {
      const id = waveformDiv.id;
      const audioSrc = waveformDiv.dataset.src;

      waveforms[id] = WaveSurfer.create({
        container: `#${id}`,
        waveColor: 'gray',
        progressColor: '#0dd7ff',
        barWidth: 0.2,
        height: 50,
        responsive: true
      });

      waveforms[id].load(audioSrc);

      waveforms[id].on('finish', () => {
        const playIcon = document.querySelector(`.play-button-container[data-wave-id="${id}"] i`);
        if (playIcon) {
          playIcon.classList.replace('bi-pause-circle', 'bi-play-circle');
        }
      });
    });

    document.querySelectorAll(".play-button-container").forEach((btn) => {
      btn.addEventListener("click", () => {
        const waveId = btn.dataset.waveId;
        const wavesurfer = waveforms[waveId];
        const playIcon = btn.querySelector("i");

        wavesurfer.playPause();
        if (wavesurfer.isPlaying()) {
          playIcon.classList.replace('bi-play-circle', 'bi-pause-circle');
        } else {
          playIcon.classList.replace('bi-pause-circle', 'bi-play-circle');
        }
      });
    });
  });
