//Name Validation
document.getElementById('Name').addEventListener('input',function() {
    let pattern = /^[A-Za-z\s]+$/;
    let errorSpan = document.getElementById('nameError');

    if(this.value !== "" && ! pattern.test(this.value)) {
        errorSpan.textContent = this.title;
    }else{
        errorSpan.textContent = "";
    }
});

//Enrollment Validation
document.getElementById('Enrollment').addEventListener('input',function() {
    let pattern = /^\d{12}$/;
    let errorSpan = document.getElementById('enrollError');

    if(this.value !== "" && ! pattern.test(this.value)) {
        errorSpan.textContent = this.title;
    }else{
        errorSpan.textContent = "";
    }
});

//contact validation
document.getElementById('Contact').addEventListener('input',function() {
    let pattern = /^\d{10}$/;
    let errorSpan = document.getElementById('contactError');

    if(this.value !== "" && ! pattern.test(this.value)) {
        errorSpan.textContent = this.title;
    }else{
        errorSpan.textContent = "";
    }
});