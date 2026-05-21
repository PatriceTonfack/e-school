/**
 * Scripts pour l'application Examlap
 */

document.addEventListener("DOMContentLoaded", () => {
  // Gestion des alertes
  const alerts = document.querySelectorAll(".alert")

  alerts.forEach((alert) => {
    setTimeout(() => {
      alert.style.opacity = "0"
      setTimeout(() => {
        alert.style.display = "none"
      }, 500)
    }, 5000)
  })

  // Gestion de l'impression
  const printButtons = document.querySelectorAll(".print-btn")

  printButtons.forEach((button) => {
    button.addEventListener("click", (e) => {
      e.preventDefault()
      window.print()
    })
  })
})
