import { Controller } from "@hotwired/stimulus"

export default class extends Controller {
    //Attribue les valeurs du traitement a la modale de maniere dynamique
    //Si le bouton n'a pas de data-id -> création, champs vides
    open(event) {
        //Retrait des message d'erreur précédent si il y en a
        const errorDivs = document.querySelectorAll('.invalid-feedback')
        errorDivs.forEach(div => div.remove())
        const errorStyle = document.querySelectorAll('.is-invalid')
        errorStyle.forEach(style => style.classList.remove('is-invalid'))

        const data = event.currentTarget.dataset

        //remplissage des champs (les id sont ceux générés par symfony)
        document.getElementById('treatment_id').value = data.id ?? ''
        document.getElementById('treatment_startDate').value = data.startDate ?? ''
        document.getElementById('treatment_medication').value = data.medication ?? ''
        document.getElementById('treatment_intakeTime').value = data.intakeTime ?? ''
        document.getElementById('treatment_comment').value = data.comment ?? ''
    }

    //Prépare la modale de suppression avec le bon traitement
    confirmDelete(event) {
        const data = event.currentTarget.dataset
        //l'url de suppression contient l'id du traitement
        document.getElementById('deleteTreatmentForm').action = data.url
        document.getElementById('deleteTreatmentName').textContent = data.medication
    }
}
