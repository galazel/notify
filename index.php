<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

</head>

<body class="bg-green-300 w-screen h-screen flex items-center justify-center">
    <div class="bg-white shadow-x1 rounded flex flex-col justify-center items-center p-10 gap-5 w-[35vw]  max-h-[70vh]">
        <h1>Notify</h1>
        <div class="note-add-input flex flex-col gap-2 items-center">
            <div class="join">
                <input type="text" placeholder="Type here" class="input w-[20vw]" id="note-input" />
                <button class="btn btn-neutral join-item add-button">Add</button>
            </div>
        </div>
        <p class="note-label text-red-500"></p>
        <div class="flex flex-col gap-5 notes overflow-auto">
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <script>

        const notes = []
        const addButton = document.querySelector('.add-button')
        const note = document.getElementById('note-input')
        const noteAddDiv = document.querySelector('.note-add-input')
        const noteLabel = document.querySelector('.note-label')
        const notesContainer = document.querySelector('.notes')
        let textArea = document.createElement('textarea')

        addButton.addEventListener('click', () => {
            if (!note.value)
                alert('enter first')
            else {
                noteLabel.innerHTML = 'Note added successfully'
                setTimeout(() => {
                    noteLabel.innerHTML = ''
                }, 2000)
                notes.push({ 'title': note.value, 'body': textArea.value })
                noteAddDiv.classList.remove('scale-y-125')
                note.value = ''
                textArea.value = ''
                textArea.classList.add('hidden')
                console.log(notes)
                showNotes()

            }
        })
        note.addEventListener('click', () => {
            if (!textArea.classList.contains('scale-y-125')) {
                noteAddDiv.classList.add('scale-y-125')
                textArea.className = 'textarea textarea-md w-[23vw]'
                noteAddDiv.appendChild(textArea)
            }
        })

        function showNotes() {
            notesContainer.innerHTML = ''
            notes.forEach((element, index) => {
                const noteDiv = document.createElement('div')
                noteDiv.className = 'card w-96 bg-base-100 card-md inset-ring-2 w-[23vw]'
                noteDiv.dataset.key = index
                noteDiv.innerHTML = `
                 <div class="card-body ">
                    <h2 class="card-title">${element.title}</h2>
                    <p>${element.body}</p>
                    <div class="justify-end card-actions">
                        <button class="btn btn-primary">Edit</button>
                        <button class="btn btn-error">Delete</button>
                    </div>
                </div>
            `
                notesContainer.appendChild(noteDiv)
            });
        }
    </script>
</body>

</html>