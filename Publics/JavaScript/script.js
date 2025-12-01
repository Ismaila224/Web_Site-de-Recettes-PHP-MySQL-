function ajouterIngredient() {
    let div = document.createElement('div');
    div.innerHTML = `
        <input type="text" name="ingredient[]" placeholder="Nom ingrédient">
        <input type="text" name="quantite[]" placeholder="Quantité">
    `;
    document.getElementById('ingredients').appendChild(div);
}

function ajouterEtape() {
    let div = document.createElement('div');
    div.innerHTML = `<input type="text" name="etape[]" placeholder="Nouvelle étape">`;
    document.getElementById('etapes').appendChild(div);
}

function ajouterTag() {
    let div = document.createElement('div');
    div.innerHTML = `<input type="text" name="tag[]" placeholder="Nouveau tag">`;
    document.getElementById('tags').appendChild(div);
}

function ajouterImage() {
    let div = document.createElement('div');
    div.innerHTML = `<input type="text" name="image_url[]" placeholder="URL image">`;
    document.getElementById('images').appendChild(div);
}