// script.js
document.addEventListener("DOMContentLoaded", () => {
    const startTime = performance.now();

    document.querySelectorAll("[data-editable]").forEach(block => {
        const key = block.getAttribute("data-editable");

        // make clickable
        block.style.cursor = "pointer";

        // click to edit
        block.addEventListener("click", () => {
            const original = block.innerText;

            const editor = document.createElement("div");
            editor.className = "inline-editor";
            editor.innerHTML = `
                <textarea class="ie-ta" style="width:100%;min-height:80px;">${original}</textarea>
                <div class="ie-controls">
                    <button class="save-btn">Save</button>
                    <button class="cancel-btn">Cancel</button>
                    <button class="reset-btn">Reset</button>
                </div>
            `;

            block.style.display = "none";
            block.after(editor);

            const ta = editor.querySelector(".ie-ta");
            const saveBtn = editor.querySelector(".save-btn");
            const cancelBtn = editor.querySelector(".cancel-btn");
            const resetBtn = editor.querySelector(".reset-btn");

            saveBtn.onclick = async () => {
                const newValue = ta.value;
                try {
                    const form = new URLSearchParams();
                    form.append('id', key);
                    form.append('content', newValue);

                    const res = await fetch('save.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: form.toString()
                    });

                    if (!res.ok) throw new Error('Network error');

                    const json = await res.json();
                    if (json.status !== 'ok') throw new Error(json.message || 'Server error');

                    block.innerHTML = newValue.replace(/\n/g, "<br>");
                    editor.remove();
                    block.style.display = "";
                } catch (err) {
                    alert('Error saving: ' + err.message);
                }
            };

            cancelBtn.onclick = () => {
                editor.remove();
                block.style.display = "";
            };

            resetBtn.onclick = async () => {
                if (!confirm('Reset this block to initial content?')) return;
                try {
                    const form = new URLSearchParams();
                    form.append('id', key);
                    form.append('content', '');
                    const res = await fetch('save.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: form.toString()
                    });
                    if (!res.ok) throw new Error('Network error');
                    const json = await res.json();
                    if (json.status !== 'ok') throw new Error(json.message || 'Server error');

                    location.reload();
                } catch (err) {
                    alert('Error resetting: ' + err.message);
                }
            };
        });
    });

    const totalTime = Math.round(performance.now() - startTime);
    const ct = document.getElementById("client-time");
    if (ct) ct.innerText = `${totalTime} ms (client)`;
});
