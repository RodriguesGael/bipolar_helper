import { Controller } from "@hotwired/stimulus"

export default class extends Controller {
    //Attribue les valeurs des humeurs a la modale de maniere dynamique
    open(event) {
        //remplissage champ date si pré éxistant
        const date = event.currentTarget.dataset.date
        const dateInput = document.getElementById('mood_day')//l'id est celui généré par symfony
        dateInput.value = date

        //remplissage champ valeur si pré éxistant
        const value = event.currentTarget.dataset.value
        const valueInput = document.getElementById('mood_value')
        valueInput.value = value
        //Affichage dynamique chiffré du champ valeur à l'ouverture
        document.getElementById('mood-value-display').textContent = valueInput.value

        //Coloration texte selecteur range avec la couleur de l'humeur
        document.getElementById('mood-value-display').classList = 'fs-5 textMood' + valueInput.value

        //remplissage champ commentaire si pré éxistant
        const comment = event.currentTarget.dataset.comment
        const commentInput = document.getElementById('mood_comment')
        commentInput.value = comment

        //Affichage dynamique bouton supprimer
        const hasMood = event.currentTarget.dataset.hasMood
        const deleteButton = document.getElementById('mood_delete')
        if (hasMood === '0') {
            deleteButton.classList.add('d-none')
        } else {
            deleteButton.classList.remove('d-none')
        }

    }
    //Pour le champ range de moodForm Value
    showValue(event) {
        //Affichage dynamique chiffré du champ valeur a la modification
        document.getElementById('mood-value-display').textContent = event.currentTarget.value
        //Coloration texte selecteur range avec la couleur de l'humeur
        document.getElementById('mood-value-display').classList = 'fs-5 textMood' + event.currentTarget.value
    }
}
