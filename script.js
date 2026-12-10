const message = document.getElementById("message");
const counter = document.getElementById("message-count");
if (message && counter) {
  const update = () => {
    counter.textContent = `${message.value.length} / ${message.maxLength}`;
  };
  message.addEventListener("input", update);
  update();
}
