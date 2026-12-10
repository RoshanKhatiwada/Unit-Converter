(() => {
  const form = document.getElementById("conversion-form");
  if (!form) return;
  const from = document.getElementById("from_unit");
  const to = document.getElementById("to_unit");
  const input = document.getElementById("from_value");
  const copy = document.getElementById("copy-result");
  const status = document.getElementById("copy-status");
  const invalidate = () => {
    document.getElementById("result-number").textContent = "—";
    document.getElementById("result-label").textContent = "READY TO CONVERT";
    document.getElementById("result-unit").textContent =
      "Your result will appear here";
    document.getElementById("equation").textContent =
      "Click Convert now to update the result.";
    copy.disabled = true;
    copy.dataset.result = "";
  };
  input.addEventListener("input", invalidate);
  from.addEventListener("change", invalidate);
  to.addEventListener("change", invalidate);
  document.getElementById("swap-units").addEventListener("click", () => {
    [from.value, to.value] = [to.value, from.value];
    invalidate();
    if (input.value && input.checkValidity()) form.requestSubmit();
  });
  copy.addEventListener("click", async () => {
    const value = copy.dataset.result;
    if (!value) return;
    try {
      await navigator.clipboard.writeText(value);
      copy.querySelector("span").textContent = "Copied!";
      status.textContent = "Result copied to clipboard.";
      setTimeout(() => {
        copy.querySelector("span").textContent = "Copy result";
      }, 1500);
    } catch (_) {
      const range = document.createRange();
      range.selectNodeContents(document.getElementById("result-number"));
      const selection = window.getSelection();
      selection.removeAllRanges();
      selection.addRange(range);
      status.textContent = "Result selected. Use your device copy command.";
      copy.querySelector("span").textContent = "Selected — copy manually";
    }
  });
})();
