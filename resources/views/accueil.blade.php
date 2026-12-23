<h1>
    Ma page insta
</h1>

<form action ="{{ route('store') }}" method="post" enctype="multipart/form-data">
 
    @csrf

<label for="">Nom</label>

<input type="text" name="nom" placeholder="Saisissez votre nom" id="">

<br>
<label for="">Choisissez une image</label>
<input type="file" name="photo"  id="">
<button type="submit">enregistrer</button>

</form>