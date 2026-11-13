import { Controller } from "@hotwired/stimulus"

export default class extends Controller {
    open(event) {
        const date = event.currentTarget.dataset.date
        const dateInput = document.getElementById('mood_day')
        dateInput.value = date
        console.log(event.currentTarget.dataset.date)
        console.log("valeur input" + dateInput.value)

    }
}
