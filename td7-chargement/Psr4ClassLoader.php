<?php   

require_once 'autoload.php';






class Psr4ClassLoader
{
  
    private string $prefix;

  
    private string $baseDir;

   
    public function __construct(string $prefix, string $baseDir)
    {
       
        $this->prefix = rtrim($prefix, '\\') . '\\';

        $this->baseDir = rtrim($baseDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
    }


    public function loadClass(string $class): void
    {
        
        $len = strlen($this->prefix);
        if (strncmp($this->prefix, $class, $len) !== 0) {
          
        }
   
        $relativeClass = substr($class, $len);

        $file = $this->baseDir . str_replace('\\', DIRECTORY_SEPARATOR, $relativeClass) . '.php';

        if (file_exists($file)) {
            require_once $file;
        }
    }


    public function register(): void
    {
        spl_autoload_register([$this, 'loadClass']);
    }
}
