/* ==========================================
   MULTI STEP FORM
========================================== */

let currentStep = 0;

const steps =
document.querySelectorAll(".step");

const prevBtn =
document.getElementById("prevBtn");

const nextBtn =
document.getElementById("nextBtn");

const submitBtn =
document.getElementById("submitBtn");

/* ==========================================
   INITIALIZE
========================================== */

showStep(currentStep);

/* ==========================================
   SHOW STEP
========================================== */

function showStep(stepIndex){

    steps.forEach((step)=>{
        step.classList.remove("active");
    });

    steps[stepIndex]
        .classList.add("active");

    updateButtons();

    updateStepper();

    window.scrollTo({
        top:0,
        behavior:"smooth"
    });
}

/* ==========================================
   BUTTONS
========================================== */

function updateButtons(){

    prevBtn.style.display =
        currentStep === 0
        ? "none"
        : "inline-block";

    if(
        currentStep ===
        steps.length - 1
    ){
        nextBtn.style.display = "none";
        submitBtn.style.display = "inline-block";
    }
    else{
        nextBtn.style.display = "inline-block";
        submitBtn.style.display = "none";
    }
}

/* ==========================================
   VALIDATE STEP
========================================== */

function validateStep(){

    const currentSection =
        steps[currentStep];

    const fields =
        currentSection.querySelectorAll(
            "input, select, textarea"
        );

    let valid = true;

    fields.forEach((field)=>{

        if(
            field.hasAttribute("required")
        ){

            if(
                field.type === "checkbox"
            ){

                if(!field.checked){

                    valid = false;

                    field.style.outline =
                    "2px solid red";
                }
                else{

                    field.style.outline =
                    "";
                }

            }
            else{

                if(
                    field.value.trim() === ""
                ){

                    valid = false;

                    field.style.borderColor =
                    "red";
                }
                else{

                    field.style.borderColor =
                    "";
                }
            }
        }
    });

    return valid;
}

/* ==========================================
   NEXT BUTTON
========================================== */

nextBtn.addEventListener(
    "click",
    ()=>{

        if(
            !validateStep()
        ){

            alert(
                "Please complete all required fields."
            );

            return;
        }

        if(
            currentStep <
            steps.length - 1
        ){

            currentStep++;

            showStep(
                currentStep
            );
        }
    }
);

/* ==========================================
   PREVIOUS BUTTON
========================================== */

prevBtn.addEventListener(
    "click",
    ()=>{

        if(currentStep > 0){

            currentStep--;

            showStep(
                currentStep
            );
        }
    }
);

/* ==========================================
   FILE PREVIEW
========================================== */

const fileInput =
document.querySelector(
    'input[type="file"]'
);

if(fileInput){

    const preview =
    document.createElement("div");

    preview.id =
    "filePreview";

    preview.style.marginTop =
    "20px";

    fileInput.parentNode.appendChild(
        preview
    );

    fileInput.addEventListener(
        "change",
        function(){

            preview.innerHTML = "";

            if(
                this.files.length === 0
            ){
                return;
            }

            Array.from(
                this.files
            ).forEach(file=>{

                const item =
                document.createElement(
                    "div"
                );

                item.style.padding =
                "8px 0";

                item.style.color =
                "#062958";

                item.innerHTML =
                "📄 " +
                file.name;

                preview.appendChild(
                    item
                );
            });
        }
    );
}

/* ==========================================
   FORM SUBMIT
========================================== */

const form =
document.getElementById(
    "applicationForm"
);

form.addEventListener(
    "submit",
    function(e){

        if(
            !validateStep()
        ){

            e.preventDefault();

            alert(
                "Please complete all required fields."
            );

            return false;
        }

        submitBtn.disabled = true;

        submitBtn.innerHTML =
        "Submitting...";

        return true;
    }
);

/* ==========================================
   OPTIONAL STEPPER SUPPORT
========================================== */

function updateStepper(){

    const circles =
    document.querySelectorAll(
        ".step-circle"
    );

    const lines =
    document.querySelectorAll(
        ".step-line"
    );

    circles.forEach(
        (circle,index)=>{

            if(
                index <= currentStep
            ){
                circle.classList.add(
                    "active"
                );
            }
            else{
                circle.classList.remove(
                    "active"
                );
            }
        }
    );

    lines.forEach(
        (line,index)=>{

            if(
                index < currentStep
            ){
                line.classList.add(
                    "active"
                );
            }
            else{
                line.classList.remove(
                    "active"
                );
            }
        }
    );
}
