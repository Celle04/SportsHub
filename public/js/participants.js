// PARTICIPANTS CRUD JAVASCRIPT
// Requires Laravel CSRF token in your layout <meta name="csrf-token" content="{{ csrf_token() }}">

document.addEventListener("DOMContentLoaded", function () {
    loadParticipants();
});

// --------------------------------------
// Fetch & Display Participants
// --------------------------------------
function loadParticipants() {
    fetch("/participants")
        .then(response => response.json())
        .then(data => renderParticipants(data))
        .catch(err => console.error("Error fetching participants:", err));
}

// Render table rows dynamically
function renderParticipants(participants) {
    const tableBody = document.querySelector("#participantsTableBody");
    if (!tableBody) return;

    tableBody.innerHTML = "";

    participants.forEach(p => {
        tableBody.innerHTML += `
            <tr class="border-b">
                <td class="p-3">${p.name}</td>
                <td class="p-3">${p.club}</td>
                <td class="p-3">${p.year_section}</td>
                <td class="p-3">${p.joined}</td>
                <td class="p-3">
                    <img src="/storage/${p.avatar}" class="h-10 w-10 rounded-full"/>
                </td>
                <td class="p-3">
                    <button onclick="editParticipant(${p.id})"
                        class="px-3 py-1 bg-yellow-500 text-white rounded">
                        Edit
                    </button>

                    <button onclick="deleteParticipant(${p.id})"
                        class="px-3 py-1 bg-red-600 text-white rounded">
                        Delete
                    </button>
                </td>
            </tr>
        `;
    });
}

// --------------------------------------
// ADD Participant
// --------------------------------------
function createParticipant() {
    const form = document.getElementById("createParticipantForm");
    const formData = new FormData(form);

    fetch("/participants", {
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": document.head.querySelector('meta[name="csrf-token"]').content
        },
        body: formData
    })
        .then(res => res.json())
        .then(() => {
            alert("Participant added!");
            form.reset();
            loadParticipants();
        })
        .catch(err => console.error("Error creating:", err));
}

// --------------------------------------
// LOAD Participant to Edit Form
// --------------------------------------
function editParticipant(id) {
    fetch(`/participants/${id}`)
        .then(res => res.json())
        .then(p => {
            document.getElementById("edit_id").value = p.id;
            document.getElementById("edit_name").value = p.name;
            document.getElementById("edit_club").value = p.club;
            document.getElementById("edit_year_section").value = p.year_section;
            document.getElementById("edit_joined").value = p.joined;

            document.getElementById("editModal").classList.remove("hidden");
        })
        .catch(err => console.error("Error loading participant:", err));
}

// --------------------------------------
// UPDATE PARTICIPANT
// --------------------------------------
function updateParticipant() {
    const id = document.getElementById("edit_id").value;
    const form = document.getElementById("editParticipantForm");
    const formData = new FormData(form);

    fetch(`/participants/${id}`, {
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": document.head.querySelector('meta[name="csrf-token"]').content,
            "X-HTTP-Method-Override": "PUT"
        },
        body: formData
    })
        .then(res => res.json())
        .then(() => {
            alert("Participant updated!");
            closeEditModal();
            loadParticipants();
        })
        .catch(err => console.error("Error updating:", err));
}

function closeEditModal() {
    document.getElementById("editModal").classList.add("hidden");
}

// --------------------------------------
// DELETE PARTICIPANT
// --------------------------------------
function deleteParticipant(id) {
    if (!confirm("Delete this participant?")) return;

    fetch(`/participants/${id}`, {
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": document.head.querySelector('meta[name="csrf-token"]').content,
            "X-HTTP-Method-Override": "DELETE"
        }
    })
        .then(res => res.json())
        .then(() => {
            alert("Participant deleted!");
            loadParticipants();
        })
        .catch(err => console.error("Error deleting:", err));
}
