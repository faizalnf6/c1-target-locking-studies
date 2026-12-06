<?php
defined('BASEPATH') OR define('BASEPATH', true);

/**
 * Study Model
 * In a full CI3 app this would extend CI_Model and use $this->db
 * Here we use an in-memory dataset for demonstration
 */
class Study_model
{
    private $studies = array();
    private $categories = array();
    
    public function __construct()
    {
        $this->_init_data();
    }
    
    private function _init_data()
    {
        $this->categories = array(
            array('slug' => 'hci', 'name' => 'HCI & Interaction', 'description' => 'Human-Computer Interaction techniques for selecting moving or difficult targets.'),
            array('slug' => 'gaze', 'name' => 'Gaze & Eye-Tracking', 'description' => 'Eye-tracking and gaze-assisted target locking and selection.'),
            array('slug' => 'aviation', 'name' => 'Aviation & Military', 'description' => 'Air combat, pilot attention, and tactical target acquisition.'),
            array('slug' => 'surgery', 'name' => 'Surgical Expertise', 'description' => 'Target-locking behaviour differences between expert and novice surgeons.'),
            array('slug' => 'gaming', 'name' => 'Gaming', 'description' => 'Gaze-enabled target locking in action games and player experience.')
        );
        
        $this->studies = array(
            array(
                'id' => 1,
                'title' => 'An evaluation of techniques for selecting moving targets',
                'authors' => 'Hasan, Yu, and Irani',
                'year' => 2009,
                'venue' => 'CHI EA \'09',
                'category_slug' => 'hci',
                'summary' => 'Introduces Comet Tails and Target Lock techniques to support accurate and fast selection of moving targets. Controlled experiment showed both techniques outperform unassisted selection with fewer errors. Participants preferred the assisted techniques.',
                'key_findings' => array(
                    'Target Lock and Comet Tails significantly reduced selection time',
                    'Error rates dropped dramatically (from ~1.38 clicks to near zero)',
                    'Strong user preference for assisted techniques over unassisted selection'
                ),
                'featured' => true
            ),
            array(
                'id' => 2,
                'title' => 'Target selection by gaze pointing and manual confirmation: performance improved by locking the gaze cursor',
                'authors' => 'Zhang, Tian, Wang, and Wei',
                'year' => 2020,
                'venue' => 'Ergonomics',
                'category_slug' => 'gaze',
                'summary' => 'Proposes a gaze-lock cursor that freezes the gaze pointer on a target before manual confirmation. This mitigates eye jitter and premature gaze move-away. Typing task experiments showed significant improvements in speed and error rate.',
                'key_findings' => array(
                    'Gaze-lock cursor increased typing speed and reduced errors',
                    'Larger key size and key gaps also improved performance',
                    'Promising approach for frequent target selection in gaze interfaces'
                ),
                'featured' => true
            ),
            array(
                'id' => 3,
                'title' => 'Experts Employ a Target-Locking Behaviour in Laparoscopic Surgery',
                'authors' => 'Aghazadeh, Fathian, Zheng, Tavakoli, and Rouhani',
                'year' => 2022,
                'venue' => 'CSME Congress',
                'category_slug' => 'surgery',
                'summary' => 'Eye-tracking study comparing expert and novice surgeons. Experts move gaze to the target in advance of the surgical instrument (target-locking strategy), while novices tend to follow the tooltip. This behavioural marker can help distinguish expertise.',
                'key_findings' => array(
                    'Experts show anticipatory target-gaze behaviour',
                    'Novices primarily track the tool tip',
                    'Target-locking can serve as an objective marker of surgical skill'
                ),
                'featured' => true
            ),
            array(
                'id' => 4,
                'title' => 'Evaluating the Effects of Gaze-Enabled Target Locking on Player Experience and Performance in Action Games',
                'authors' => 'Medialogy Master Thesis (Aalborg University)',
                'year' => 2021,
                'venue' => 'Master Thesis',
                'category_slug' => 'gaming',
                'summary' => 'Investigates eye-tracking as a supplement or replacement for traditional controller input for target locking in a custom action game. Within-subjects experiment measured flow, usability, and preference.',
                'key_findings' => array(
                    'Controller + gaze condition produced significantly higher sense of flow',
                    'Participants preferred gaze-enabled solutions over controller-only',
                    'Gaze target-locking remains rare in commercial games'
                ),
                'featured' => false
            ),
            array(
                'id' => 5,
                'title' => 'Eye Tracking-Based Target Designation in Simulated Close Range Air Combat',
                'authors' => 'O\'Connell, Castor, Pousette, and Krantz',
                'year' => 2012,
                'venue' => 'HFES Proceedings',
                'category_slug' => 'aviation',
                'summary' => 'Integrated a modern eye-tracker into an advanced flight simulator. Compared target designation via HUD, Helmet Mounted Display (HMD), and eye-tracking. Eye-tracking showed significant advantages in time to designate targets.',
                'key_findings' => array(
                    'Eye-tracking target designation was faster than HUD and HMD modes',
                    'Maintaining speed and tactical position is critical in air combat',
                    'Remote eye tracking has become viable for cockpit applications'
                ),
                'featured' => false
            ),
            array(
                'id' => 6,
                'title' => 'Pilots\' Attention Distributions Between Chasing a Moving Target and a Stationary Target',
                'authors' => 'Various (military pilot study)',
                'year' => 2016,
                'venue' => 'Aerospace Medicine',
                'category_slug' => 'aviation',
                'summary' => 'Examined F-16 pilots\' eye movements during air-to-air (moving) vs air-to-surface (stationary) target scenarios in a simulator. Different visual scan patterns and cognitive load (pupil size) were observed across searching, aiming, and lock-on phases.',
                'key_findings' => array(
                    'Significant differences in fixation percentage during searching phase',
                    'Aiming at stationary targets produced larger pupil size (higher cognitive load)',
                    'Task characteristics strongly influence visual behaviour'
                ),
                'featured' => false
            ),
            array(
                'id' => 7,
                'title' => 'Contextual cueing during lethal force training: How target design and repetition can alter threat assessments',
                'authors' => 'Military Psychology study',
                'year' => 2023,
                'venue' => 'Military Psychology',
                'category_slug' => 'aviation',
                'summary' => 'Demonstrates that repeated use of the same photorealistic targets can create contextual cueing effects, allowing observers to recall weapon locations instead of performing naturalistic threat assessment. This can invalidate training validity.',
                'key_findings' => array(
                    'Robust contextual cueing even with simple actor-only stimuli',
                    'Effects observed in both novices and trained professionals with rifles',
                    'Uncontrolled target repetition can change fundamental threat assessment processes'
                ),
                'featured' => false
            ),
            array(
                'id' => 8,
                'title' => 'Target Lock: robust real time adaptive visual tracker',
                'authors' => 'Wahab and Abas',
                'year' => 2012,
                'venue' => 'SPIE ICDIP',
                'category_slug' => 'hci',
                'summary' => 'Addresses the problem of incorrect online learning in adaptive visual trackers. Proposes a validation-update strategy using boosted ensemble of Local Dominant Orientation features paired with Lucas-Kanade tracking.',
                'key_findings' => array(
                    'Validation-update reduces false patch updating',
                    'Good performance across varied scenarios in BoBot dataset',
                    'Combines classifier with normalized cross-correlation'
                ),
                'featured' => false
            )
        );
    }
    
    public function get_all()
    {
        return $this->studies;
    }
    
    public function get_by_id($id)
    {
        foreach ($this->studies as $study) {
            if ($study['id'] == $id) {
                return $study;
            }
        }
        return null;
    }
    
    public function get_by_category($slug)
    {
        $result = array();
        foreach ($this->studies as $study) {
            if ($study['category_slug'] === $slug) {
                $result[] = $study;
            }
        }
        return $result;
    }
    
    public function get_featured($limit = 3)
    {
        $featured = array();
        foreach ($this->studies as $study) {
            if (!empty($study['featured'])) {
                $featured[] = $study;
                if (count($featured) >= $limit) break;
            }
        }
        return $featured;
    }
    
    public function get_related($category_slug, $exclude_id, $limit = 3)
    {
        $result = array();
        foreach ($this->studies as $study) {
            if ($study['category_slug'] === $category_slug && $study['id'] != $exclude_id) {
                $result[] = $study;
                if (count($result) >= $limit) break;
            }
        }
        return $result;
    }
    
    public function get_categories()
    {
        return $this->categories;
    }
    
    public function get_category_by_slug($slug)
    {
        foreach ($this->categories as $cat) {
            if ($cat['slug'] === $slug) {
                return $cat;
            }
        }
        return null;
    }
    
    public function get_stats()
    {
        return array(
            'total_studies' => count($this->studies),
            'total_categories' => count($this->categories),
            'featured_count' => count($this->get_featured(100))
        );
    }
}
