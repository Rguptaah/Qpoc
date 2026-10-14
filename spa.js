document.addEventListener("DOMContentLoaded", loadDashboard);

async function loadDashboard(){
    const res = await api('load_dashboard');
    document.getElementById('dashboard').innerHTML = res.html;
    show('dashboard');
}

function show(id){
    ['dashboard','questionnaire','report'].forEach(d=>{
        document.getElementById(d).classList.add('hidden');
    });
    document.getElementById(id).classList.remove('hidden');
}

async function continuePatient(ref){
    const res = await api('resume_patient',{ref});
    document.getElementById('questionnaire').innerHTML = res.html;
    show('questionnaire');
}

async function viewFinalReport(ref){
    const res = await api('final_report',{ref});
    document.getElementById('report').innerHTML = res.html;
    show('report');
}

async function backToDashboard(){
    loadDashboard();
}

async function submitQuestionnaire(type){

    const form = document.getElementById('spaForm');
    const formData = new FormData(form);
    const payload = {};

    formData.forEach((v,k)=>payload[k]=v);

    payload.type = type;

    const res = await api('submit_'+type, payload);

    if(res.success){
        loadDashboard();
    } else {
        alert(res.error || 'Submission failed');
    }
}
