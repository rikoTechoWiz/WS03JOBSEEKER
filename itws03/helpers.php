<?php
 
/**
*Get the oath
*@param string $path
*return string
**/

function basePath($path=''){
    return __DIR__.'/'.$path;
}

/**
 * load view
 * @param string $name
 * @return void;
 */
function viewPartials($name){
    $viewPath= basePath("views/{$name}.view.php");
    
    if(file_exists($viewPath)){
        require $viewPath;
    }else{
        echo "View {$name} not found :(";
    }
}


function loadPartials($name){
    $partialPath = basePath("views/partials/{$name}.php");
    
    if(file_exists($partialPath)){
        require $partialPath;
    }else{
        echo "Partial {$name} not found :(";
    }
}










?>