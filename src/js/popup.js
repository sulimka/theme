/*
 * Popup
 */
function InitPopups() {
	class Popup {
		constructor(el) {
			this.query(el);
			this.events();
		}

		query(el) {
			this.popup = el;
			this.closeButton = el.querySelector('.popup__close');
			this.buttons = [
				...document.querySelectorAll(`a[href="#${el.id}"]`),
			];
		}

		events() {
			this.buttons.forEach((button) =>
				button.addEventListener('click', () => this.popup.showModal())
			);

			if (this.closeButton) {
				this.closeButton.addEventListener('click', () =>
					this.popup.close()
				);
			}

			// Close when clicking the backdrop (outside the dialog box).
			this.popup.addEventListener('click', (e) => {
				const rect = this.popup.getBoundingClientRect();
				const clickedOutside =
					e.clientX < rect.left ||
					e.clientX > rect.right ||
					e.clientY < rect.top ||
					e.clientY > rect.bottom;

				if (clickedOutside) {
					this.popup.close();
				}
			});

			this.autoOpen();
		}

		// Auto-open after a delay, only once per visitor (localStorage).
		autoOpen() {
			const raw = this.popup.dataset.autoopen;
			if (raw === undefined) {
				return;
			}

			const delay = parseInt(raw, 10);
			if (isNaN(delay) || delay < 0) {
				return;
			}

			const key = `popup_autoopen_${this.popup.id}`;
			if (localStorage.getItem(key)) {
				return;
			}

			setTimeout(() => {
				if (!this.popup.open) {
					this.popup.showModal();
				}
				localStorage.setItem(key, '1');
			}, delay * 1000);
		}
	}

	window.popups = [];

	document.querySelectorAll('dialog').forEach((el) => {
		window.popups.push(new Popup(el));
	});
}

export default InitPopups;
