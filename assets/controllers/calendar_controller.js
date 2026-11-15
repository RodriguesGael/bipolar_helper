import { Controller } from "@hotwired/stimulus"

export default class extends Controller {
    //Attribue les valeurs des humeurs a la modale de maniere dynamique
    open(event) {
        const date = event.currentTarget.dataset.date
        const dateInput = document.getElementById('mood_day')//l'id est celui généré par symfony
        dateInput.value = date

        const value = event.currentTarget.dataset.value
        const valueInput = document.getElementById('mood_value')
        valueInput.value = value

        const comment = event.currentTarget.dataset.comment
        const commentInput = document.getElementById('mood_comment')
        commentInput.value = comment

        document.getElementById('mood-value-display').textContent = valueInput.value

    }
    //Pour le champ range de moodForm Value
    showValue(event) {
        document.getElementById('mood-value-display').textContent = event.currentTarget.value
    }
    showCard(event) {
        const card = event.currentTarget
    }
}
