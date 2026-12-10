<article class="page-content">
    <h1>About Target Locking Studies</h1>
    
    <p class="lead">
        This project is a small educational catalog of research related to <strong>target locking</strong> 
        and target selection techniques.
    </p>
    
    <h2>What is “Target Locking”?</h2>
    <p>
        Target locking refers to the process of acquiring, selecting, and maintaining focus on a specific 
        object or location. It appears across many domains:
    </p>
    <ul>
        <li><strong>HCI</strong> — techniques such as Target Lock and Comet Tails that help users click moving targets more accurately.</li>
        <li><strong>Gaze interaction</strong> — locking the gaze cursor on a target before manual confirmation to reduce jitter and errors.</li>
        <li><strong>Surgery</strong> — expert surgeons tend to look at the target ahead of the instrument (target-locking strategy), while novices often follow the tool tip.</li>
        <li><strong>Aviation & military</strong> — rapid target designation in air combat, attention distribution while chasing moving vs stationary targets, and the effects of repeated target exposure in lethal-force training.</li>
        <li><strong>Gaming</strong> — gaze-assisted target locking as a complement or alternative to traditional controllers.</li>
    </ul>
    
    <h2>About the Technical Implementation</h2>
    <p>
        This application is built in the classic <strong>CodeIgniter 3 style</strong> (the architecture found in 
        repositories such as the previously discussed <code>kidino/CodeIgniter-1</code>, which is actually a 
        CI 3.0-dev snapshot rather than the original 2006 CodeIgniter 1.x).
    </p>
    <ul>
        <li>MVC separation (Controllers, Models, Views)</li>
        <li>Base controller pattern (<code>MY_Controller</code>)</li>
        <li>Simple routing and URL helpers</li>
        <li>In-memory model data (easily replaceable with a real database and Query Builder in a full CI installation)</li>
    </ul>
    
    <p>
        The original CodeIgniter 1.x (2006) is historically important but no longer practical for new projects 
        on modern PHP. This demo follows the well-known lightweight CI3 architecture that many developers still recognise.
    </p>
    
    <h2>Purpose</h2>
    <p>
        The site is intended as a learning / demonstration project: both for exploring the topic of target locking 
        research and for showing a clean, simple CodeIgniter-style application structure.
    </p>
    
    <p>
        <a href="<?= site_url('studies') ?>" class="btn btn-primary">Browse the study catalog</a>
    </p>
</article>
