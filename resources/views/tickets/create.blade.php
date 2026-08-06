<!-- Open the modal using ID.showModal() method -->

<dialog id="my_modal_1" class="modal">
    <div class="modal-box">
        <h3 class="text-lg font-bold">Hello!</h3>
        <p class="py-4">Press ESC key or click the button below to close</p>
        <div class="modal-action">
            <form action="{{ route('tickets.store') }}" method="post">
                @csrf
                
                <!-- if there is a button in form, it will close the modal -->
                <a class="btn" onclick="my_modal_1.close()">close</a>
                <button class="btn btn-primary">save</button>
            </form>
        </div>
    </div>
</dialog>
