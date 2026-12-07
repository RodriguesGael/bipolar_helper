import { Controller } from "@hotwired/stimulus"
import { Modal, Toast } from "bootstrap"

export default class extends Controller {
    static targets = ['futureToast', 'modal']

    //Toast d'erreur au clic sur un jour futur, a la place de la modale
    showFutureToast() {
        this.closeAll()
        Toast.getOrCreateInstance(this.futureToastTarget).show()
    }

    //1er clic agrandit si texte coupé, sinon modale
    showCard(event) {
        const card = event.currentTarget

        //contenu plus haut que la case = texte coupé
        const textIsCut = card.scrollHeight > card.clientHeight

        //pas de commentaire, texte entier ou déjà ouverte -> modale
        if (card.dataset.comment === '' || !textIsCut || card.classList.contains('calendar-card-expanded')) {
            this.closeAll()
            this.open(card)
            Modal.getOrCreateInstance(this.modalTarget).show()
            return
        }

        this.closeAll()
        card.classList.add('calendar-card-expanded')
    }

    //Clic ailleurs sur la page : referme la case ouverte
    close(event) {
        if (event.target.closest('.calendar-card-expanded')) {
            return
        }
        this.closeAll()
    }

    closeAll() {
        this.element.querySelectorAll('.calendar-card-expanded').forEach((card) => {
            card.classList.remove('calendar-card-expanded')
        })
    }

    //Affichage bouton supprimer du formulaire seulement si il est possible de supprimer
    toggleDeleteButton(hasMood) {
        const deleteButton = document.getElementById('mood_delete')
        if (hasMood === '1') {
            deleteButton.classList.remove('d-none')
        } else {
            deleteButton.classList.add('d-none')
        }
    }

    //Attribue les valeurs des humeurs a la modale de maniere dynamique
    open(card) {
        //Retrait des message d'erreur précédent si il y en a
        const errorDivs = document.querySelectorAll('.invalid-feedback')
        errorDivs.forEach(div => div.remove())
        const errorStyle = document.querySelectorAll('.is-invalid')
        errorStyle.forEach(style => style.classList.remove('is-invalid'))

        //remplissage champ date si pré éxistant
        const date = card.dataset.date
        const dateInput = document.getElementById('mood_day')//l'id est celui généré par symfony
        dateInput.value = date

        //remplissage champ valeur si pré éxistant
        const value = card.dataset.value
        const valueInput = document.getElementById('mood_value')
        valueInput.value = value
        //Affichage dynamique chiffré du champ valeur à l'ouverture
        document.getElementById('mood-value-display').textContent = valueInput.value

        //Coloration texte selecteur range avec la couleur de l'humeur
        document.getElementById('mood-value-display').classList = 'fs-5 textMood' + valueInput.value

        //remplissage champ commentaire si pré éxistant
        const comment = card.dataset.comment
        const commentInput = document.getElementById('mood_comment')
        commentInput.value = comment

        //Affichage dynamique bouton supprimer
        this.toggleDeleteButton(card.dataset.hasMood)
        this.characterLeft()

    }
    //Pour le champ range de moodForm Value
    showValue(event) {
        //Affichage dynamique chiffré du champ valeur a la modification
        document.getElementById('mood-value-display').textContent = event.currentTarget.value
        //Coloration texte selecteur range avec la couleur de l'humeur
        document.getElementById('mood-value-display').classList = 'fs-5 textMood' + event.currentTarget.value
    }

    //Affichage caractères restant pour le champ commentaires
    characterLeft() {
        const textArea = document.getElementById('mood_comment');
        const charCount = document.getElementById('characterCount');
        // Nombre maximum de caractères autorisés
        const maxLength = textArea.getAttribute('maxlength');
        // Nombre de caractères actuellement saisis
        const currentLength = textArea.value.length;
        // Calcul des caractères restants
        const remaining = maxLength - currentLength;
        charCount.textContent = remaining + ' caractères restants';

    }
}
