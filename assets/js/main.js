function cambiarTema() {

    const body = document.body;

    if (body.classList.contains("oscuro")) {

        body.classList.remove("oscuro");
        body.classList.add("claro");

        localStorage.setItem("tema", "claro");

    } else {

        body.classList.remove("claro");
        body.classList.add("oscuro");

        localStorage.setItem("tema", "oscuro");
    }
}

window.addEventListener("load", function () {

    const tema = localStorage.getItem("tema");

    if (tema === "claro" || tema === "oscuro") {

        document.body.classList.add(tema);

    } else {

        document.body.classList.add("claro");
    }
});

document.addEventListener("submit", function (event) {
    const form = event.target;

    if (!(form instanceof HTMLFormElement)) {
        return;
    }

    const mensaje = form.dataset.confirm;

    if (mensaje && !window.confirm(mensaje)) {
        event.preventDefault();
    }
});
