//réouverture de la modale si le formulaire a des erreurs
//affichage d'un toast plutot, la seul erreur possible étant de remplir un jour futur
/* static values = { openModal: Boolean }
connect() {
    if (this.openModalValue) {
        const valueInput = document.getElementById('mood_value')
        const valueDisplay = document.getElementById('mood-value-display')
        valueDisplay.textContent = valueInput.value
        valueDisplay.classList = 'fs-5 textMood' + valueInput.value

        //Affichage du bouton supprimer selon le jour envoyé
        const dateInput = document.getElementById('mood_day')
        const card = this.element.querySelector(`[data-date="${dateInput.value}"]`)
        this.toggleDeleteButton(card ? card.dataset.hasMood : '0')

        Modal.getOrCreateInstance(document.getElementById('moodModal')).show()
    }
        dans la div data controller calendar : data-calendar-open-modal-value="{{ openModal ? 'true' : 'false' }}"
    dans le moodController : 'openModal' => $form->isSubmitted() && !$form->isValid() //Réouverture modal si le formulaire déclare une erreur 

} */