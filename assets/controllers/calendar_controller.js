import { Controller } from "@hotwired/stimulus"
import { Modal } from "bootstrap"

export default class extends Controller {
    //1er clic : agrandit la case pour lire, 2e clic : ouvre le formulaire
    showCard(event) {
        const card = event.currentTarget

        //contenu plus haut que la case visible = texte coupé
        const textIsCut = card.scrollHeight > card.clientHeight

        //jour sans commentaire, texte déjà entier ou case déjà ouverte : on ouvre le formulaire
        if (card.dataset.comment === '' || !textIsCut || card.classList.contains('calendar-card-expanded')) {
            this.open(card)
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

    //Attribue les valeurs des humeurs a la modale puis l'ouvre
    open(card) {
        const dateInput = document.getElementById('mood_day')//l'id est celui généré par symfony
        dateInput.value = card.dataset.date

        const valueInput = document.getElementById('mood_value')
        valueInput.value = card.dataset.value

        const commentInput = document.getElementById('mood_comment')
        commentInput.value = card.dataset.comment

        document.getElementById('mood-value-display').textContent = valueInput.value

        this.closeAll()
        Modal.getOrCreateInstance(document.getElementById('exampleModal')).show()
    }

    //Pour le champ range de moodForm Value
    showValue(event) {
        document.getElementById('mood-value-display').textContent = event.currentTarget.value
    }
}
