
<div class="min-h-screen bg-slate-100 flex items-center justify-center p-5">

    <form action="" method="POST"
        class="w-full max-w-md rounded-2xl bg-white p-8 shadow-lg">

        <h2 class="mb-2 text-2xl font-bold text-slate-800">Create New Article</h2>
        <p class="mb-6 text-sm text-slate-500">Please enter your information below.</p>
        <div class="mb-5">
            <label for="title" class="mb-2 block text-sm font-semibold text-slate-700">Article Title</label>

            <input
                type="text" id="title" name="title" placeholder="Enter article title..."
                class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-100"
            >
        </div>

        <button type="submit"
            class="w-full rounded-xl bg-indigo-600 px-5 py-3 font-semibold text-white shadow-md transition hover:bg-indigo-700 hover:shadow-lg active:scale-95">
            Submit
        </button>

    </form>

</div>
