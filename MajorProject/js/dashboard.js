console.log("dashboard.js LOADED");
// alert("dashboard.js loaded");

function getCookie(name) {
    let cookies = document.cookie.split(";");

    for (let i = 0; i < cookies.length; i++) {
        let c = cookies[i].trim();
        if (c.startsWith(name + "=")) {
            return c.substring(name.length + 1);
        }
    }
    return "";
}

let currentUserRole = "";

function loadUserSession(){

fetch("get_session.php")
.then(res => res.json())
.then(data => {

    currentUserRole = data.role;

    const mdBtn = document.getElementById("mdBtn");
    const adminBtn = document.getElementById("adminBtn");

    if(mdBtn){
        mdBtn.style.display = (currentUserRole === "md") ? "block" : "none";
    }

    if(adminBtn){
        adminBtn.style.display = (currentUserRole === "md") ? "block" : "none";
    }

    loadDashboard();
});
}


function showUserInfo() {
    let userId = getCookie("userId");

    const userSpan = document.getElementById("ui-userid");
    const timeSpan = document.getElementById("ui-logintime");

    // Decode userId
    if (userId) userId = decodeURIComponent(userId);

    // 🔥 Current IST Time
    function updateTime() {
        let istTime = new Date().toLocaleTimeString("en-IN", {
            timeZone: "Asia/Kolkata"
        });

        if (timeSpan) timeSpan.innerText = istTime;
    }

    // Show userId
    if (userSpan && userId) userSpan.innerText = userId;

    // Initial call
    updateTime();

    // ⏱️ Update every second (live clock)
    setInterval(updateTime, 1000);
}


function loadDashboard() {

    const contentArea = document.getElementById("content-area");

    // 🔴 MD DASHBOARD
    if(currentUserRole === "md"){

        contentArea.innerHTML = `
        <div class="dashboard-content-area">
            <h2>Dashboard</h2>

            <div class="dash-grid">

                <div class="dash-card">
                    <h2>New Reports</h2>
                    <h1 id="md_reports">0</h1>
                    <p>Awaiting review</p>
                </div>

                <div class="dash-card">
                    <h2>Approved</h2>
                    <h1 id="md_approved">0</h1>
                    <p>Reports approved</p>
                </div>

                <div class="dash-card">
                    <h2>Rejected</h2>
                    <h1 id="md_rejected">0</h1>
                    <p>Sent back to tech</p>
                </div>

                <div class="dash-card">
                    <h2>Queries Raised</h2>
                    <h1 id="md_query">0</h1>
                    <p>Pending</p>
                </div>

            </div>
            </div>
        `;

        loadMdDashboard();

    }

    // 🔵 TECHNICIAN DASHBOARD
    else if(currentUserRole === "technician"){

        contentArea.innerHTML = `
        <div class="dashboard-content-area">
            <h2>Dashboard</h2>

            <div class="dash-grid">

                <div class="dash-card">
                    <h2>Total Patients</h2>
                    <h1 id="tech_patients">0</h1>
                </div>

                <div class="dash-card">
                    <h2>Total Tests</h2>
                    <h1 id="tech_tests">0</h1>
                </div>

                <div class="dash-card">
                    <h2>Pending Reports</h2>
                    <h1 id="tech_pending">0</h1>
                </div>

                <div class="dash-card">
                    <h2>Sent to MD</h2>
                    <h1 id="tech_sent">0</h1>
                </div>

                <div class="dash-card">
                    <h2>Rejected</h2>
                    <h1 id="tech_rejected">0</h1>
                </div>

            </div>
            </div>
        `;

        loadTechDashboard();
    }
}

function loadMdDashboard(){

    fetch("get_md_dashboard.php")
    .then(res => res.json())
    .then(data => {
        console.log("MD DATA:", data);
        document.getElementById("md_reports").innerText = data.total_reports;
        document.getElementById("md_approved").innerText = data.approved;
        document.getElementById("md_rejected").innerText = data.rejected;
        document.getElementById("md_query").innerText = data.pending;

    });
}

function loadTechDashboard(){

    fetch("get_tech_dashboard.php")
    .then(res => res.json())
    .then(data => {
        
        console.log("TECH DATA:", data);

        document.getElementById("tech_patients").innerText = data.total_patients;
        document.getElementById("tech_tests").innerText = data.total_tests;
        document.getElementById("tech_pending").innerText = data.pending;
        document.getElementById("tech_sent").innerText = data.sent_to_md;
        document.getElementById("tech_rejected").innerText = data.rejected;

    });
}

// -------------------- ADMIN PANNEL ------------------------
function loadAdminPanel() {

    const adminBtn = document.getElementById("adminBtn");

if(adminBtn){
    if(currentUserRole === "md"){
        adminBtn.style.display = "block";
    } else {
        adminBtn.style.display = "none";
    }
}
    fetch("admin_pannel.html")
        .then(res => res.text())
        .then(html => {
            document.getElementById("content-area").innerHTML = html;
            loadUsers();
        })
        .catch(error => {
            console.error("Error loading admin panel:", error);
        });

}



function loadUsers() {

    fetch("/MajorProject/fetch_users.php", {
    credentials: "include"
})
.then(res => res.json())
.then(data => {

    console.log("API Response:", data);

    // 🔴 If error or debug response
    if(!Array.isArray(data)){
        alert("Not user list: " + JSON.stringify(data));
        return;
    }

    const tbody = document.getElementById("users-table-body");
    tbody.innerHTML = "";

    data.forEach((user, index) => {
        tbody.innerHTML += `
            <tr>
                <td>${index + 1}</td>
                <td>${user.username}</td>
                <td>${user.qualification}</td>
                <td>${user.userid}</td>
                <td>${user.registered_at}</td>
            </tr>
        `;
    });

})
.catch(error => {
    console.error("Error loading users:", error);
});
}


// ---------- PATIENT ENTRY -----------


function loadPatientEntry() {
    fetch("patient_entry.html")
        .then(res => res.text())
        
        .then(html => {
            document.getElementById("content-area").innerHTML = html;
            
            const patientIdField = document.getElementById("patient-id");
            if(patientIdField){
                patientIdField.value = "";
            }

            window.lastSavedPatientId = null;

            showUserInfo(); 

            

            const form = document.getElementById("patient-form");

            if (!form) {
                console.error("Patient form not found");
                return;
            }

            form.addEventListener("submit", function (e) {
                e.preventDefault();   // page reload 
                savePatient();
            });

            

            console.log("Patient form loaded & submit handler attached");
            
            const searchBtn = document.getElementById("search-btn");

            if(searchBtn){
                searchBtn.onclick = searchPatient;
            }

            loadDoctorsDropdown();
            loadAvailableTests();
        });
}

function searchPatient(){

    const keyword = document.getElementById("search-patient").value;

    fetch("/MajorProject/search_patient.php?keyword=" + encodeURIComponent(keyword))
    .then(res => res.json())
    .then(data => {

        const list = document.getElementById("search-results"); // ✅ FIX
        list.innerHTML = "";

        if(data.status !== "success"){
            list.innerHTML = "No data found";
            return;
        }

        data.data.forEach(p => {

            const div = document.createElement("div");

            div.innerHTML = `
                ${p.name} | 
                ${p.report_id ? "Report: " + p.report_id : "<span style='color:red;'>Report Not Yet Generated</span>"} | 
                ${p.created_at}
            `;

            div.onclick = () => fillPatientForm(p);

            list.appendChild(div);
        });

    });

}

function fillPatientForm(p){
    document.getElementById("patient-id").value = p.patient_id;  
    // Patient details
    document.getElementById("patient-title").value = p.title;
    document.getElementById("patient-name").value = p.name;
    document.getElementById("patient-age").value = p.age;
    document.getElementById("patient-age-unit").value = p.age_unit;
    document.getElementById("patient-gender").value = p.gender;
    document.getElementById("patient-phone").value = p.phone;

    document.getElementById("doctorSelect").value = p.doctor_id;
    document.getElementById("sample-collected").value = p.sample_collected;

    document.getElementById("total-bill").textContent = p.total_bill;

    // store patient id
    window.lastSavedPatientId = p.patient_id;

    // 🔥 load selected tests
    loadPatientTests(p.patient_id);

}

function loadPatientTests(patientId){

    fetch("get_patient_tests.php?patient_id=" + patientId)
    .then(res => res.json())
    .then(data => {

        const selected = document.getElementById("selected-tests");
        selected.innerHTML = "";

        let total = 0;

        data.forEach(t => {

            const div = document.createElement("div");
            div.className = "test-item";

            div.dataset.testId = t.test_id;
            div.dataset.price = t.price;

            div.textContent = t.test_name;

            div.onclick = () => toggleSelect(div);
            
            selected.appendChild(div);

            total += Number(t.price);

        });

        document.getElementById("total-bill").textContent = total;

    });

}

// ------------- GENERATE REPORT ----------------

function loadGenerateReport() {
    fetch("generate_report.html")
        .then(res => res.text())
        .then(html => {
            document.getElementById("content-area").innerHTML = html;

            showUserInfo();

            loadReportPatients();
        });
}


function fillValues(data){

if(!data.values) return;

data.values.forEach(v => {

let input = document.querySelector(
`input[data-subtest-id="${v.sub_test_id}"]`
);

if(input){
input.value = v.result_value;
}

});

}


//  --------------- Patints Load ---------------
function loadReportPatients(name = "", date = "") {
    fetch(`fetch_patients_for_report.php?name=${encodeURIComponent(name)}&date=${encodeURIComponent(date)}`)
        .then(res => res.text())
        .then(text => {
            console.log("RAW RESPONSE:", text);
             let data;
        try {
            data = JSON.parse(text);   // 🔥 IMPORTANT
        } catch (e) {
            console.error("JSON Parse Error:", e);
            return;
        }
        const tbody = document.getElementById("report-patient-body");
        tbody.innerHTML = "";

    // 🔴 QUERY PATIENTS TOP
    data.sort((a, b) => {
        if(a.status === "query" && b.status !== "query") return -1;
        if(a.status !== "query" && b.status === "query") return 1;
        return 0;
    });

    if (data.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="5" class="empty-msg">
                            All reports generated
                        </td>
                    </tr>
                `;
                return;
            }

let html = "";

data.forEach((p, i) => {

let actionBtn = "";
let rowClass = "";

if(!p.status){
    actionBtn = `<button class="generate-btn"
        onclick="generateAndOpen(${p.patient_id})""style="
            background-color: #38b425; 
            color: white; ">
        Generate
    </button>`;
}
else if(p.status === "techdraft"){
    actionBtn = `<button class="draft-btn"
        onclick="loadValueEntry(${p.patient_id},${p.report_id})""style="
            background-color: #055bfb; 
            color: white; ">
        Draft
    </button>`;
}
else if(p.status === "view"){
    actionBtn = `<button class="view-btn" id="pending-btn"
        onclick="loadValueEntry(${p.patient_id},${p.report_id})""style="
            background-color: #22c92a; 
            color: white; ">
        Continue
    </button>`;
}
else if(p.status === "sent_to_md" || p.status === "resent_to_md"){
    actionBtn = `<button class="pending-btn"
        onclick="loadValueEntry(${p.patient_id},${p.report_id})""style="
            background-color: #fbb105; 
            color: white; ">
        Pending
    </button>`;
}
else if(p.status === "query"){
    actionBtn = `<button class="pending-btn"
        onclick="loadValueEntry(${p.patient_id},${p.report_id})"style="
            background-color: #fb0d05; 
            color: white; ">
        Query
    </button>`;
    // rowClass = "query-row";
}
else if(p.status === "approved"){
    rowClass = "approved-row";
}

html += `
<tr class="${rowClass}">
<td>${i+1}</td>
<td>${p.name}</td>
<td>${p.age} ${p.age_unit}</td>
<td>${p.date}</td>
<td>${actionBtn}</td>
</tr>
`;
});

tbody.innerHTML = html;
        })
        .catch(err => console.error("Report load error:", err));
}


// ----------Back Button ----------

function backToGenerate(){

 loadGenerateReport();

}


// -------------- Search Button ---------
function searchReportPatients() {
    const nameInput = document.getElementById("search-name");
    const dateInput = document.getElementById("search-date");

    if (!nameInput || !dateInput) {
        console.error("Search inputs not loaded yet");
        return;
    }

    const name = nameInput.value;
    const date = dateInput.value;

    console.log("Searching:", name, date);
    loadReportPatients(name, date);
}


function generateAndOpen(patient_id){

fetch("generate_report.php", {
method:"POST",
headers:{"Content-Type":"application/json"},
body:JSON.stringify({patient_id})
})
.then(res => res.text())
.then(data => {

console.log("SERVER RESPONSE:", data);

let json = JSON.parse(data);

console.log(json);

if(json.status==="success"){

loadValueEntry(patient_id,json.report_id);

}

});

}

// -------------- Removing report generated patients ----------------
function generateReport(patient_id) {

    generateAndOpen(patient_id);
//     fetch("generate_report.php", {
//         method: "POST",
//         headers: { "Content-Type": "application/json" },
//         body: JSON.stringify({ patient_id })
//     })
//     .then(res => res.json())
//     .then(data => {
//         alert(data.message);
//         window.isMDView = false;
//         loadReportPatients(); 
//     });
}

// -------------Value Entery---------------------

function loadValueEntry(patient_id, report_id){
    console.log("Current Role:", currentUserRole);

    if(!report_id){
        alert("Report ID missing!");
        return;
    }

    window.currentPatientId = patient_id;
    window.currentReportId = report_id;

    fetch("value_entery.html")
    .then(res => res.text())
    .then(html => {
        document.getElementById("content-area").innerHTML = html;
        const backBtn = document.getElementById("backBtn");

        if(backBtn){
            backBtn.onclick = function(){
        
                if(currentUserRole === "md"){
                    openMDPanel();   
                }
                else if(currentUserRole === "technician"){
                    loadGenerateReport();
                }
        
            };
        }
        showUserInfo();
        loadPatientTestData(report_id, function(){

        fetch("get_report_details.php?report_id=" + report_id)
        .then(res => res.json())
        .then(data => {
    
            console.log("API DATA:", data);

            window.currentPatientMobile = data?.patient?.mobile || "";

            console.log("Mobile:", window.currentPatientMobile);
    
            // 🔴 values auto fill
            fillValues(data);
    
            const reportStatus = data?.patient?.status || null;
    
            console.log("Report Status:", reportStatus);
    
      

        // Buttons
            const saveBtn = document.getElementById("saveBtn");
            const sendBtn = document.getElementById("sendToMdBtn");
            const queryBtn = document.getElementById("sendQueryBtn");
            const approveBtn = document.getElementById("approveBtn");

            const printWithBtn = document.getElementById("printWithBtn");
            if(printWithBtn){
                printWithBtn.onclick = printWithLetterhead;
            }

            const printWithoutBtn = document.getElementById("printWithoutBtn");
            if(printWithoutBtn){
                printWithoutBtn.onclick = printWithoutLetterhead;
            }

            const queryBoxDisplay = document.getElementById("mdQueryBoxDisplay");
            const queryInput = document.getElementById("mdQueryBox");

            // 🔹 Reset all buttons & query box
            [saveBtn, sendBtn, queryBtn, approveBtn, printWithBtn, printWithoutBtn].forEach(b => { if(b) b.style.display="none"; });
            if(queryBoxDisplay) queryBoxDisplay.innerHTML = "";
            if(queryInput) queryInput.style.display="none";

             

                // ==========================
                       // Technician view
                // ==========================


            if(currentUserRole === "technician"){

    // Hide all MD buttons
    document.querySelectorAll(".md-btn").forEach(b => b.style.display="none");

    // 🔴 If already sent → disable everything
    if((reportStatus === "sent_to_md" || reportStatus === "resent_to_md") && !data.query_note){

        document.querySelectorAll("input, textarea")
        .forEach(inp => inp.disabled = true);

        if(saveBtn) saveBtn.style.display="none";
        if(sendBtn) sendBtn.style.display="none";

        if(queryBoxDisplay){
            queryBoxDisplay.innerHTML = `
            <div style="background:#e5e7eb;padding:10px;border-radius:6px;margin-bottom:10px;">
            <b style="color:#374151;">Report already sent to MD</b>
            </div>`;
        }

        return;
    }

    // ✅ Save button always visible
    if(saveBtn){
        saveBtn.style.display="inline-block";
        saveBtn.innerText="Save";
        saveBtn.onclick = saveReportValues;
    }

    // ✅ Send button logic
    if(sendBtn){
        sendBtn.style.display = "none"; // default hidden
        sendBtn.onclick = sendToMD;

        // 🔥 IMPORTANT: show only if already saved
        if(reportStatus === "techdraft" || reportStatus === "view"){
            sendBtn.style.display = "inline-block";
        }
    }

    // Show MD query
    if((reportStatus === "query" || reportStatus === "md_query") && queryBoxDisplay){

        queryBoxDisplay.innerHTML = `
        <div style="background:#fee2e2;padding:10px;border-radius:6px;margin-bottom:10px;">
        <b style="color:red;">MD Query:</b>
        <p style="color:red;margin:5px 0;">
        ${data.query_note || ""}
        </p>
        </div>`;
    }

    return;
}
            // ==========================
              // MD view
            // ==========================
            if(currentUserRole === "md"){
            
                // Save (MD)
                if(saveBtn){
                    saveBtn.style.display="inline-block";
                    saveBtn.innerText="Save (MD)";
                    saveBtn.onclick = function(){
                        saveReportValues();
            
                        // After Save show Print buttons
                        if(printWithBtn) printWithBtn.style.display="inline-block";
                        if(printWithoutBtn) printWithoutBtn.style.display="inline-block";
                    };
                }
            
                // Query textbox
                if(queryInput) queryInput.style.display="block";
            
                // Query button
                if(queryBtn){
                    queryBtn.style.display="inline-block";
                    queryBtn.onclick = submitMdQuery;
                }
            
                // Approve button
                if(approveBtn){
                    approveBtn.style.display="inline-block";
                    approveBtn.onclick = function(){
                        approveReport();
            
                        // After approve show print buttons
                        if(printWithBtn) printWithBtn.style.display="inline-block";
                        if(printWithoutBtn) printWithoutBtn.style.display="inline-block";
                    };
                }
            
                // Print buttons initially hidden
                if(printWithBtn) printWithBtn.style.display="none";
                if(printWithoutBtn) printWithoutBtn.style.display="none";
            
                // Show previous query
                if(reportStatus==="query" && queryBoxDisplay && data.query_note){
                queryBoxDisplay.innerHTML = `
                    <div style="background:#fee2e2;padding:10px;border-radius:6px;margin-bottom:10px;">
                        <b style="color:red;">Previous Query:</b>
                        <p style="color:red;margin:5px 0;">${data.query_note}</p>
                    </div>
                `;
            }
            
                return;
            }

            // ==========================
            // Approved report (disable inputs)
            // ==========================
            if(reportStatus === "approved"){
                document.querySelectorAll("input, textarea").forEach(inp => inp.disabled=true);
                if(currentUserRole === "md"){
                    if(printWithBtn) printWithBtn.style.display="inline-block";
                    if(printWithoutBtn) printWithoutBtn.style.display="inline-block";
                }
            }

        })
        .catch(err => console.error("Fetch report details error:", err));

    });

})
.catch(err => console.error("Load value entry HTML error:", err));

}
  

    

// ==========================
// LOAD PATIENT TESTS & SUB-TESTS
// ==========================
function loadPatientTestData(report_id, callback){
    console.log("Loading report:", report_id);

    fetch("fetch_selected_test_for_report.php?report_id=" + report_id)
    .then(res => res.text())
    .then(text => {
        console.log("SERVER RESPONSE (tests):", text);
        let data;
        try { data = JSON.parse(text); } 
        catch(e){ console.error("JSON Parse Error (tests):", e); alert("Error parsing JSON from server."); return; }

        if(data.status !== "success"){ alert("Error loading report"); return; }

        const p = data.patient;
        if(p){

    const nameEl = document.getElementById("p-name");
    const ageEl = document.getElementById("p-age");
    const genderEl = document.getElementById("p-gender");
    const dateEl = document.getElementById("p-date");

    if(nameEl) nameEl.innerText = p.name || "";
    if(ageEl) ageEl.innerText = p.age || "";
    if(genderEl) genderEl.innerText = p.gender || "";
    if(dateEl && p.created_at) dateEl.innerText = p.created_at.split('.')[0];
}

        const tbody = document.getElementById("report-table-body");
        const mdQueryBox = document.getElementById("mdQueryBox");
        tbody.innerHTML = "";

        data.tests.forEach(test => {
            tbody.innerHTML += `<tr style="background:#d9edf7;font-weight:bold;"><td colspan="4">${test.test_name}</td></tr>`;

            test.sub_tests.forEach(sub => {
                if(!sub.parameters || sub.parameters.length===0){
                    tbody.innerHTML +=  `<tr>
                        <td>${sub.sub_test_name}</td>
                        <td><input type="text"
                         name="result_value[]"
                         data-subtest-id="${sub.sub_test_id}" value="${sub.result_value || ''}"></td>
                        <td>${sub.unit || ''}</td>
                        <td>${sub.normal_range || ''}</td>
                    </tr>`;
                } else {
                    tbody.innerHTML += `<tr style="background:#f5f5f5;font-weight:bold;"><td>${sub.sub_test_name}</td><td></td><td></td><td></td></tr>`;
                    sub.parameters.forEach(param => {

    let field = "";

    // 🔥 if options available → dropdown
    if(param.options && param.options.trim() !== ""){

        let options = param.options.split(",");

        field = `<select data-subtest-id="${param.sub_sub_test_id}">
            <option value="">-- Select --</option>
            ${options.map(opt => `
                <option value="${opt.trim()}" 
                    ${opt.trim() === (param.result_value || "") ? "selected" : ""}>
                    ${opt.trim()}
                </option>
            `).join("")}
        </select>`;

    } else {

        // 🔥 else → normal input
        field = `<input type="text" 
            data-subtest-id="${param.sub_sub_test_id}" 
            value="${param.result_value || ''}">`;
    }

    tbody.innerHTML += `<tr>
        <td style="padding-left:40px;">${param.name}</td>
        <td>${field}</td>
        <td>${param.unit || ''}</td>
        <td>${param.normal_range || ''}</td>
    </tr>`;
});
                }
            });

            // MD Description box
            if(currentUserRole==="md" && mdQueryBox){
                mdQueryBox.style.display="block";
                tbody.innerHTML += `<tr>
                    <td colspan="4">
                        <label><b>Description:</b></label><br>
                        <textarea class="test-description" data-test-id="${test.test_id}" style="width:100%; height:70px;">${test.description || ''}</textarea>
                    </td>
                </tr>`;
            }
        });
        if(callback)
        {
            callback();
        }
    })
    .catch(err => console.error("Load patient tests error:", err));
}

function collectResults(){

let results = [];

document.querySelectorAll("input[data-subtest-id]").forEach(input=>{

let val = input.value.trim();
let sid = input.dataset.subtestId;

if(val !== ""){
results.push({
sub_test_id: sid,
value: val
});
}

});

return results;

}

// ----------- Saving Report Values -------------
function saveReportValues(){

    if (window.isSaving) return;
    window.isSaving = true;

    const results = [];
    const testDetails = [];

    document.querySelectorAll("[data-subtest-id]").forEach(el => {

    const subTestId = el.dataset.subtestId;
    const value = el.value.trim();

    if (subTestId && value !== "") {
        results.push({
            sub_test_id: subTestId,
            value: value
        });
    }
    console.log("Saving:", subTestId, value);

});
    

    document.querySelectorAll(".test-description").forEach(box => {

    const testId = box.dataset.testId;

    testDetails.push({
        test_id: testId,
        category: "",     // if not needed
        checked: false,   // if not needed
        description: box.value.trim()
    });
    });

    console.log("Results:", results);
    console.log("testDetails:", testDetails);

    if (!window.currentPatientId) {
        alert("Patient ID missing!");
        window.isSaving = false;
        return;
    }

    fetch("save_report.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({
        report_id: window.currentReportId,
        patient_id: window.currentPatientId,
        results: results,
        tests: testDetails
    })
    })
    .then(res => {
        console.log("Response status:", res.status);
        return res.text();   // 👈 json नको, text घेऊ
    })
    .then(text => {
    
        console.log("Raw server response:", text);
    
        try {
            const data = JSON.parse(text);
    
            alert(data.message || "Report Saved Successfully");
    
            if (data.status === "success") {

    alert("Report Saved Successfully");

    if(currentUserRole === "technician"){

        const sendBtn = document.getElementById("sendToMdBtn");

        if(sendBtn){
            sendBtn.style.display = "inline-block";
            sendBtn.disabled = false;
        }

    }
}
    
        } catch(e) {
            console.error("JSON Parse Error:", e);
            alert("Invalid JSON from server");
        }
    
        window.isSaving = false;
    })
    .catch(err => {
        console.error("Save error:", err);
        alert("Fetch failed");
        window.isSaving = false;
    });
}




// ----------- SENDING REPORT TO MD ---------

function sendToMD() {

    const sendBtn = document.getElementById("sendToMdBtn");
    if(sendBtn) sendBtn.disabled = true;

    fetch("send_to_md.php", {
        method: "POST",
        headers: {"Content-Type":"application/json"},
        body: JSON.stringify({
            report_id: window.currentReportId,
            patient_id: window.currentPatientId
        })
    })
    .then(res => res.json())
    .then(data => {
    alert(data.message);

    if(data.status === "success"){
        loadGenerateReport(); // remove from generate list
    }
});
}


// -------------- MD PANEL --------------



function openMDPanel() {

    if(currentUserRole !== "md"){
        alert("Access Denied");
        return;
    }

    fetch("md_panel.html")
    .then(res => res.text())
    .then(data => {
        const content = document.getElementById("content-area");
        if(content){
            content.innerHTML = data;
            loadReports();
        }
    });
}

function loadReports() {
    fetch("md_panel.php")
    .then(res => res.json())
    .then(data => {

        let table = document.getElementById("reportTable");
        if(!table) return;

        table.innerHTML = "";

        if(!data || data.length === 0){
            table.innerHTML = `
                <tr>
                    <td colspan="4">No Reports Found</td>
                </tr>
            `;
            return;
        }

        data.forEach((row, index) => {

    let buttonText = "View";
    let btnStyle = "";
    // if(row.status === "mddraft"){
    //     buttonText = "Draft";
    // }

    if(row.status === "approved"){
        buttonText = "Print";
        btnStyle = "background:#16a34a; color:white;";
    }

    else if(row.status === "query"){
        buttonText = "Pending";
        btnStyle = "background:#ef4444; color:white;";
    }
    
    else{
        buttonText = "View";
        btnStyle = "background:#3b82f6; color:white;"; // blue
    }
    table.innerHTML += `
        <tr data-report-id="${row.report_id}">
            <td>${index + 1}</td>
            <td>${row.name}</td>
            <td>${row.created_at}</td>
            <td>
                <button onclick="viewReport(${row.report_id}, ${row.patient_id})"style="${btnStyle} padding:12px 14px; border:none; border-radius:6px; cursor:pointer;">
                    ${buttonText}
                </button>
            </td>
        </tr>
    `;
});

    });
}



// --------- View Reports Button -----------
function viewReport(report_id, patient_id){

    if(!report_id){
        alert("Invalid Report ID");
        return;
    }

    loadValueEntry(patient_id, report_id);  // ✅ correct
}


function approveReport(){

    const approveBtn = document.getElementById("approveBtn");

    if(!confirm("Are you sure you want to approve this report?")) return;

    // 🔴 Disable button after first click
    if(approveBtn){
        approveBtn.disabled = true;
        approveBtn.innerText = "Approving...";
    }

    fetch("md_action.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
            report_id: window.currentReportId,
            action: "approve"
        })
    })
    .then(res => res.json())
    .then(data => {

        alert(data.message);

        if(data.status === "success"){

            const row = document.querySelector(`[data-report-id="${window.currentReportId}"]`);
            if(row){
                loadReports();
            }

        }else{
            // ❗ if error enable again
            if(approveBtn){
                approveBtn.disabled = false;
                approveBtn.innerText = "Approve";
            }
        }

    })
    .catch(err=>{
        console.error(err);

        if(approveBtn){
            approveBtn.disabled = false;
            approveBtn.innerText = "Approve";
        }
    });
}

function submitMdQuery(){

    const queryText = document.getElementById("mdQueryBox").value.trim();

    if(queryText === ""){
        alert("Enter query first");
        return;
    }

    fetch("md_action.php",{
        method:"POST",
        headers:{"Content-Type":"application/json"},
        body:JSON.stringify({
            report_id:window.currentReportId,
            action:"query",
            md_query:queryText
        })
    })
    .then(res=>res.json())
    .then(data=>{
        alert(data.message || "Query sent");
        loadGenerateReport();
    });
}

// ------------GENERATE REPORT ----------------
// function printWithLetterhead(){
// console.log("PRINT BUTTON CLICKED");
// window.open(
// "generate_pdf_with_letterhead.php?report_id=" + window.currentReportId,
// "_blank"
// );

// }

function printWithLetterhead(){

    let reportId = window.currentReportId;
    let mobile = window.currentPatientMobile;

    fetch("mark_as_printed.php", {
        method: "POST",
        headers: {"Content-Type":"application/json"},
        body: JSON.stringify({ report_id: reportId })
    });


    // ✅ correct ngrok URL (no space)
    let pdfUrl = "https://nonartistical-tilda-nonrepressible.ngrok-free.dev/MajorProject/generate_pdf_with_letterhead.php?report_id=" + reportId;

    let confirmSend = confirm("Do you want to send this report to WhatsApp?");

    if(confirmSend){

        if(!mobile || mobile.length < 10){
            alert("Mobile number not available");
            return;
        }

        let message = "Your Lab Report is ready:\n\n" + pdfUrl;

        let whatsappURL = "https://wa.me/91" + mobile + "?text=" + encodeURIComponent(message);

        // ✅ open WhatsApp
        window.open(whatsappURL, "_blank");

        // ✅ open PDF
        setTimeout(() => {
            window.open(pdfUrl, "_blank");
        }, 1000);

    } else {
        window.open(pdfUrl, "_blank");
        setTimeout(() => {
        loadReports();
    }, 1000);
    }
}


function printWithoutLetterhead(){
    window.open(
        "generate_pdf_without_letterhead.php?report_id=" + window.currentReportId,
        "_blank"
    );
}


// --------------Patients History ---------------
function openHistory(){

    fetch("history.html")
    .then(res => res.text())
    .then(html => {
        document.getElementById("content-area").innerHTML = html;

        // 👉 IMPORTANT (after HTML load)
        loadPatientHistory();
    });

}

function loadPatientHistory(){

    let table = document.getElementById("historyTable");

    if(!table){
        console.error("historyTable not found");
        return;
    }

    fetch("get_patient_history.php")
    .then(res => res.json())
    .then(data => {

        table.innerHTML = "";

        if(data.length === 0){
            table.innerHTML = `<tr><td colspan="6">No Records Found</td></tr>`;
            return;
        }

        data.forEach((row, index) => {

            let entryDate = row.entry_date ? row.entry_date.split('.')[0] : "";
            let reportDate = row.report_date ? row.report_date.split('.')[0] : "";

            table.innerHTML += `
            <tr>
                <td>${index + 1}</td>
                <td>${row.name}</td>
                <td>${entryDate}</td>
                <td>${row.tests || "-"}</td>
                <td>${reportDate || "-"}</td>
                <td>
                    <button id = "history_report" onclick="openReport(${row.report_id})">📄 Report</button>
                    <button id = "history_bill" onclick="openBill(${row.patient_id})">💰 Bill</button>
                </td>
            </tr>
            `;
        });

    });
}

function openReport(reportId){
    if(!reportId){
        alert("Report not available");
        return;
    }

    window.open(
        "generate_pdf_with_letterhead.php?report_id=" + reportId,
        "_blank"
    );
}

function openBill(patientId){
    window.open(
        "print_bill.php?patient_id=" + patientId,
        "_blank"
    );
}

// ------------------DOCTOR MASTER -----------------
let doctorMasterLoaded = false;
function loadDoctorMaster() {
    const contentArea = document.getElementById("content-area");

    fetch("doctor_master.html")
        .then(res => res.text())
        .then(html => {
            contentArea.innerHTML = html;

            document.getElementById("save-doctor-btn").addEventListener("click", saveDoctor);

            document.getElementById("view-doctors-btn").addEventListener("click", () => {
                loadDoctorListPage();
            });
        });
}

function loadDoctorListPage() {
    const contentArea = document.getElementById("content-area");

    fetch("doctor_list.html")
        .then(res => res.text())
        .then(html => {
            contentArea.innerHTML = html;
            loadDoctorList();
        });
}

function loadDoctorList() {
    const contentArea = document.getElementById('content-area');

    fetch('doctor_list.html')
        .then(res => res.text())
        .then(html => {
            contentArea.innerHTML = html;

            fetch('fetch_doctors.php')
                .then(res => res.json())
                .then(data => {
                    const tbody = document.getElementById('doctorTableBody');
                    tbody.innerHTML = "";

                    data.forEach((d, i) => {
                        const tr = document.createElement('tr');
                        tr.innerHTML = `
                            <td>${i + 1}</td>
                            <td>${d.doctorname}</td>
                            <td>${d.qualification}</td>
                            <td>${d.specialization || ''}</td>
                            <td>${d.contact_no || ''}</td>
                        `;
                        tbody.appendChild(tr);
                    });
                });
        });
}



// ---------------- TEST MASTER ------------------

let editingTestId = null;
let isSaving = false;

function loadTestMaster() {
    fetch("test_master.html")
        .then(res => res.text())
        .then(html => {
            document.getElementById("content-area").innerHTML = html;

            document.getElementById("saveTestBtn")
                .addEventListener("click", saveTestMaster);

            // If editing mode
            if (editingTestId !== null) {
                document.getElementById("saveTestBtn").innerText = "Update Test";
            }
        })
        .catch(err => console.error(err));
}


// ---------------- ADD SUB TEST ------------------

function addSubTest() {
    const container = document.getElementById("subTestContainer");

    const div = document.createElement("div");
    div.className = "sub-test";

    div.innerHTML = `
        <div class="row">
            <input placeholder="Sub-Test Name">
            <input placeholder="Unit">
            <input placeholder="Normal Range">
            <input placeholder="Options">
            <button class="delete-btn"
                onclick="this.parentElement.parentElement.remove()">❌</button>
        </div>

        <div class="parameters"></div>

        <button class="addParameter"
            onclick="addParameter(this)">+ Add Parameter</button>
    `;

    container.appendChild(div);
}


// ---------------- ADD PARAMETER ------------------

function addParameter(btn) {
    const paramDiv = btn.previousElementSibling;

    const row = document.createElement("div");
    row.className = "row";

    row.innerHTML = `
        <input placeholder="Parameter Name">
        <input placeholder="Unit">
        <input placeholder="Normal Range">
        <input placeholder="Options">
        <button class="delete-btn"
            onclick="this.parentElement.remove()">❌</button>
    `;

    paramDiv.appendChild(row);
}



// ---------------- SAVE / UPDATE TEST ------------------

function saveTestMaster() {

    if (isSaving) return;

    const mainTestName = document.getElementById("mainTestName").value.trim();
    const mainTestPrice = document.getElementById("mainTestPrice").value.trim();

    if (mainTestName === "" || mainTestPrice === "") {
        alert("Please fill Main Test Name and Price");
        return;
    }

    isSaving = true;

    let subTests = [];
    let hasError = false;

    document.querySelectorAll(".sub-test").forEach(sub => {

        const inputs = sub.querySelectorAll(".row input");

        if (inputs[0].value.trim() === "") {
            hasError = true;
        }

        let subTest = {
            name: inputs[0].value,
            unit: inputs[1].value,
            normal_range: inputs[2].value,
            options: inputs[3].value,
            parameters: []
        };

        sub.querySelectorAll(".parameters .row").forEach(p => {

            const ip = p.querySelectorAll("input");

            if (ip[0].value.trim() === "") {
                hasError = true;
            }

            subTest.parameters.push({
                name: ip[0].value,
                unit: ip[1].value,
                normal_range: ip[2].value,
                options: ip[3].value
            });
        });

        subTests.push(subTest);
    });

    if (hasError) {
        alert("Please fill all Sub Test / Parameter fields");
        isSaving = false;
        return;
    }

    // 🔥 Decide Insert or Update
    let url = "save_test.php";

    if (editingTestId !== null) {
        url = "update_test.php";
    }

    fetch(url, {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({
        test_id: editingTestId,
        test_name: mainTestName,
        price: mainTestPrice,
        sub_tests: subTests
    })
})
.then(res => res.text())   // 👈 change json to text
.then(data => {
    console.log("Server Response:", data);
    alert(data);
})
.catch(err => {
    console.error("Full Error:", err);
    alert("Error saving test");
})
.finally(() => {
    isSaving = false;
});

}



// ---------------- TEST LIST ------------------

function loadTestList() {
    fetch("test_list.html")
        .then(res => res.text())
        .then(html => {
            document.getElementById("content-area").innerHTML = html;

            fetch("fetch_tests.php")
                .then(res => res.json())
                .then(data => {

                    const tbody = document.getElementById("testTableBody");
                    tbody.innerHTML = "";

                    data.forEach((t, i) => {

                        const tr = document.createElement("tr");

                        tr.innerHTML = `
                            <td>${i + 1}</td>
                            <td>${t.test_name}</td>
                            <td>${t.price}</td>
                            <td>
                                <button id="edit-test" onclick="editTest(${t.test_id})">✏ Edit</button>
                                <button id="delete-test" onclick="deleteTest(${t.test_id})">🗑 Delete</button>
                            </td>
                        `;

                        tbody.appendChild(tr);
                    });
                });
        });
}



// ---------------- DELETE TEST ------------------

function deleteTest(testId) {

    if (!confirm("Do you want to delete test?")) return;

    fetch("delete_test.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ test_id: testId })
    })
    .then(res => res.json())
    .then(data => {

        alert(data.message);

        if (data.status === "success") {
            loadTestList();
        }
    });
}



// ---------------- EDIT TEST ------------------

function editTest(testId) {

    fetch("fetch_single_test.php?id=" + testId)
        .then(res => res.json())
        .then(data => {

            editingTestId = testId;

            loadTestMaster();

            setTimeout(() => {

                document.getElementById("mainTestName").value = data.test_name;
                document.getElementById("mainTestPrice").value = data.price;

                const container = document.getElementById("subTestContainer");
                container.innerHTML = "";

                data.sub_tests.forEach(st => {

                    addSubTest();

                    const lastSub = document.querySelector(".sub-test:last-child");
                    const inputs = lastSub.querySelectorAll(".row input");

                    inputs[0].value = st.name;
                    inputs[1].value = st.unit;
                    inputs[2].value = st.normal_range;
                    inputs[3].value = st.options;

                    if (st.parameters) {
                        st.parameters.forEach(p => {

                            addParameter(lastSub.querySelector(".addParameter"));

                            const rows = lastSub.querySelectorAll(".parameters .row");
                            const lastRow = rows[rows.length - 1];
                            const pInputs = lastRow.querySelectorAll("input");

                            pInputs[0].value = p.name;
                            pInputs[1].value = p.unit;
                            pInputs[2].value = p.normal_range;
                            pInputs[3].value = p.options;
                        });
                    }
                });

            }, 400);
        });
}




// =================Patient LOAD DOCTORS =================
function loadDoctorsDropdown() {
    fetch("fetch_doctors.php")
        .then(res => res.json())
        .then(data => {
            const doctorSelect = document.getElementById("doctorSelect");

            if (!doctorSelect) {
                console.error("doctorSelect NOT FOUND in patient_entry.html");
                return;
            }

            doctorSelect.innerHTML = `<option value="">-- Select Doctor --</option>`;

            data.forEach(doc => {
                const option = document.createElement("option");
                option.value = doc.doctor_id;
                option.textContent = doc.doctorname + " (" + doc.qualification + ")";
                doctorSelect.appendChild(option);
            });
        })
        .catch(err => console.error("Doctor load error:", err));
}



// ================= SAVE PATIENT =================

function savePatient() {

    const form = document.getElementById("patient-form");
    if (!form) {
        console.error("Patient form not found");
        return;
    }

    // selected tests with price
    const tests = [];
    document.querySelectorAll("#selected-tests .test-item").forEach(t => {
        tests.push({
            test_id: t.dataset.testId,
            price: t.dataset.price
        });
    });

    if (tests.length === 0) {
        alert("Please select at least one test");
        return;
    }

    const payload = {
        patient_id: document.getElementById("patient-id").value,
        title: document.getElementById("patient-title").value,
        name: document.getElementById("patient-name").value,
        age: document.getElementById("patient-age").value,
        age_unit: document.getElementById("patient-age-unit").value,
        gender: document.getElementById("patient-gender").value,
        phone: document.getElementById("patient-phone").value,
        doctor_id: document.getElementById("doctorSelect").value,
        doctor_name: document.getElementById("doctor-name").value,
        sample_collected: document.getElementById("sample-collected").value,
        total_bill: document.getElementById("total-bill").textContent,
        tests: tests
    };

    console.log("Sending payload:", payload);

    fetch("save_patient.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify(payload)
    })
    .then(res => res.text())
    .then(data => {

        console.log("RAW Server Response:", data);

        try{

            const json = JSON.parse(data);

            console.log("Server Response:", json);
            alert(json.message);

            if (json.status === "success") {

                // store patient id globally
                window.lastSavedPatientId = json.patient_id;

                // RESET FORM
                // form.reset();

                document.getElementById("selected-tests").innerHTML = "";
                document.getElementById("total-bill").textContent = "0";

                loadAvailableTests();
            }

        }catch(e){
            console.error("Invalid JSON from server");
            alert("Server error. Check console.");
        }

    })
    .catch(err => console.error("Save patient error:", err));
}

document.addEventListener("click", function(e){

    if(e.target && e.target.id === "print-bill-btn"){

        const tests = document.querySelectorAll("#selected-tests .test-item");

        // if(tests.length === 0){
        //     alert("Please select test first");
        //     return;
        // }

        if(!window.lastSavedPatientId){
            alert("Please save patient first");
            return;
        }

        window.open("print_bill.php?patient_id=" + window.lastSavedPatientId, "_blank");
    }

});

document.addEventListener("click", function(e){

    if(e.target && e.target.id === "clear-form-btn"){

    if(confirm("Clear all form data?")){

        const form = document.getElementById("patient-form");

        if(form){
            form.reset();
        }

        document.getElementById("selected-tests").innerHTML = "";
        document.getElementById("total-bill").textContent = "0";

        loadAvailableTests();
    }
}

});



function saveDoctor() {
    const fd = new FormData();
    fd.append("doctor-name", document.getElementById("doctor-name").value);
    fd.append("doctor-qualification", document.getElementById("doctor-qualification").value);
    fd.append("doctor-specialization", document.getElementById("doctor-specialization").value);
    fd.append("doctor-contact", document.getElementById("doctor-contact").value);

    fetch("save_doctor.php", {
        method: "POST",
        body: fd
    })
    .then(res => res.json())
    .then(data => {
        alert(data.message);
        if (data.status === "success") {
            document.getElementById("doctor-form").reset();
        }
    });
}


// -------------Load Available test in patient entery --------------

function loadAvailableTests() {
    fetch("fetch_tests.php")
        .then(res => res.json())
        .then(data => {
            const availableTests = document.getElementById("available-tests");
            if (!availableTests) return;

            availableTests.innerHTML = "";

            data.forEach(t => {
                const div = document.createElement("div");
                div.className = "test-item";
                // div.dataset.price = t.price;
                div.dataset.testId = t.test_id;
                div.dataset.price = t.price;

                div.textContent = `${t.test_name}`;

                div.onclick = () => toggleSelect(div);
                availableTests.appendChild(div);
            });
        });
}

// ----------Select and unselect test inpatient entery--------------------

function toggleSelect(el) {
    el.classList.toggle("selected");
}

// ------------ Add and Remove Tests --------------



// ---------------- Select list + bill Update---------------

document.addEventListener("click", function (e) {
    if (e.target.id === "add-test") {
        document.querySelectorAll("#available-tests .selected").forEach(t => {
            t.classList.remove("selected");
            document.getElementById("selected-tests").appendChild(t);
        });
        calculateBill();
    }

    if (e.target.id === "remove-test") {
        document.querySelectorAll("#selected-tests .selected").forEach(t => {
            t.classList.remove("selected");
            document.getElementById("available-tests").appendChild(t);
        });
        calculateBill();
    }
});




// -------------Bill calculation------------------
function calculateBill() {
    let total = 0;

    document.querySelectorAll("#selected-tests .test-item").forEach(t => {
        total += Number(t.dataset.price);
    });

    document.getElementById("total-bill").textContent = total;
}




window.onload = function(){

    loadUserSession();   // 🔥 role load
    loadDashboard();     // dashboard open

};

