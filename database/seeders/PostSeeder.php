<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $posts = [
            [
                'title' => '5 Mindfulness Techniques for Daily Peace',
                'excerpt' => 'Discover simple yet powerful mindfulness practices that you can incorporate into your daily routine to cultivate inner peace and reduce stress.',
                'body' => "In our fast-paced world, finding moments of peace can feel impossible. But mindfulness doesn't require hours of meditation or a quiet retreat. Here are five techniques you can practice anywhere, anytime.\n\n1. The 5-4-3-2-1 Grounding Technique\nWhen anxiety strikes, use your senses to anchor yourself. Name 5 things you can see, 4 you can touch, 3 you can hear, 2 you can smell, and 1 you can taste. This simple exercise brings you back to the present moment.\n\n2. Mindful Breathing\nTake three deep breaths. Breathe in for a count of four, hold for four, and exhale for six. This activates your parasympathetic nervous system, naturally calming your body and mind.\n\n3. Body Scan Meditation\nSpend just 5 minutes scanning your body from head to toe. Notice any tension without judgment. This practice helps you reconnect with your physical self and release stored stress.\n\n4. Mindful Walking\nTransform your daily walk into a meditation. Feel your feet touching the ground, notice the air on your skin, and observe the world around you without labeling or judging.\n\n5. Gratitude Pause\nBefore meals, take a moment to appreciate your food. This simple practice shifts your mind toward gratitude and presence.\n\nRemember, mindfulness is a practice, not perfection. Start with just one technique and build from there. Your mental wellness journey is unique to you.",
                'author' => 'Dr. Sarah Mitchell',
                'published_at' => now()->subDays(2),
            ],
            [
                'title' => 'Understanding Anxiety: You Are Not Alone',
                'excerpt' => 'Anxiety affects millions worldwide. Learn about the nature of anxiety, its common symptoms, and practical strategies for managing it effectively.',
                'body' => "Anxiety is more than just feeling stressed. It's a persistent feeling of worry or fear that can affect your daily life. If you're experiencing anxiety, know that you're not alone—and help is available.\n\nWhat Is Anxiety?\nAnxiety is your body's natural response to stress. It's that feeling of fear or apprehension about what's to come. For some, anxiety becomes overwhelming and interferes with daily activities.\n\nCommon Symptoms\n- Excessive worry\n- Restlessness or feeling on edge\n- Difficulty concentrating\n- Sleep disturbances\n- Physical symptoms like rapid heartbeat, sweating, or trembling\n\nUnderstanding Your Triggers\nKeep a journal to identify patterns. Do certain situations, people, or times of day trigger your anxiety? Awareness is the first step toward management.\n\nPractical Management Strategies\n\nEstablish a Routine: Structure provides a sense of control and predictability, which can reduce anxiety.\n\nLimit Caffeine and Alcohol: Both can trigger or worsen anxiety symptoms.\n\nExercise Regularly: Physical activity reduces stress hormones and promotes the release of endorphins.\n\nPractice Deep Breathing: When anxiety strikes, slow, deep breaths can help calm your nervous system.\n\nChallenge Negative Thoughts: Ask yourself if your worries are based on facts or assumptions. Often, we catastrophize situations that are unlikely to occur.\n\nWhen to Seek Professional Help\nIf anxiety is significantly impacting your life, don't hesitate to reach out to a mental health professional. Therapy, particularly Cognitive Behavioral Therapy (CBT), has proven highly effective for anxiety disorders.\n\nRemember, seeking help is a sign of strength, not weakness. You deserve support on your journey to wellness.",
                'author' => 'Dr. Michael Chen',
                'published_at' => now()->subDays(5),
            ],
            [
                'title' => 'The Power of Sleep for Mental Health',
                'excerpt' => 'Quality sleep is fundamental to mental wellness. Explore the connection between sleep and mental health, plus tips for better rest.',
                'body' => "Sleep and mental health are deeply interconnected. Poor sleep can worsen mental health conditions, while mental health issues can make it harder to sleep. Breaking this cycle is crucial for overall wellness.\n\nWhy Sleep Matters\nDuring sleep, your brain processes emotions, consolidates memories, and clears out toxins. Lack of quality sleep affects:\n- Mood regulation\n- Cognitive function\n- Stress response\n- Emotional resilience\n\nThe Sleep-Mental Health Connection\nResearch shows that people with insomnia are ten times more likely to develop depression and seventeen times more likely to experience anxiety. Conversely, treating sleep problems can significantly improve mental health symptoms.\n\nCreating a Sleep Sanctuary\n\nOptimize Your Environment\n- Keep your bedroom cool (60-67°F is ideal)\n- Use blackout curtains or an eye mask\n- Minimize noise or use white noise\n- Invest in a comfortable mattress and pillows\n\nEstablish a Bedtime Routine\n- Go to bed and wake up at the same time daily\n- Avoid screens for at least one hour before bed\n- Practice relaxation techniques like gentle stretching or reading\n- Take a warm bath or shower\n\nMind Your Diet\n- Avoid large meals, caffeine, and alcohol close to bedtime\n- Try sleep-promoting foods like almonds, chamomile tea, or kiwi\n\nManage Racing Thoughts\nIf your mind won't settle:\n- Keep a worry journal by your bed\n- Practice the 4-7-8 breathing technique\n- Try progressive muscle relaxation\n- Listen to calming music or a sleep meditation\n\nWhen to Seek Help\nIf sleep problems persist despite good sleep hygiene, consult a healthcare provider. Sleep disorders like sleep apnea or restless leg syndrome require professional treatment.\n\nPrioritize your sleep—it's not a luxury, it's a necessity for mental health.",
                'author' => 'Emma Thompson',
                'published_at' => now()->subDays(7),
            ],
            [
                'title' => 'Building Resilience: Bouncing Back from Adversity',
                'excerpt' => "Resilience isn't about avoiding stress—it's about learning to thrive despite it. Discover how to build mental resilience and emotional strength.",
                'body' => "Life will inevitably bring challenges, losses, and setbacks. Resilience is what helps us navigate these difficulties and emerge stronger. The good news? Resilience can be developed and strengthened over time.\n\nWhat Is Resilience?\nResilience is the ability to adapt well in the face of adversity, trauma, tragedy, or significant stress. It's not about being unaffected by difficulties, but rather about bouncing back from them.\n\nKey Components of Resilience\n\n1. Self-Awareness\nUnderstand your emotions, triggers, and patterns. Regular self-reflection through journaling or meditation builds this awareness.\n\n2. Realistic Optimism\nMaintain hope while being grounded in reality. Acknowledge challenges while believing in your ability to overcome them.\n\n3. Strong Relationships\nConnection is crucial. Nurture relationships with people who support and believe in you.\n\n4. Problem-Solving Skills\nBreak challenges into manageable steps. Focus on what you can control and take action, however small.\n\n5. Self-Care\nPhysical health supports mental resilience. Exercise, nutrition, and sleep are foundational.\n\nBuilding Your Resilience\n\nReframe Challenges\nInstead of asking \"Why is this happening to me?\" try \"What can I learn from this?\" or \"How can I grow through this?\"\n\nPractice Self-Compassion\nTreat yourself with the same kindness you'd offer a good friend. Acknowledge your struggles without harsh self-judgment.\n\nDevelop a Growth Mindset\nView abilities and intelligence as qualities you can develop rather than fixed traits. Embrace challenges as opportunities for growth.\n\nFind Meaning\nEven in difficult times, look for purpose. This might mean helping others, pursuing a passion, or working toward a goal.\n\nMaintain Perspective\nRemind yourself that difficult times are temporary. You've overcome challenges before, and you will again.\n\nThe Journey Forward\nBuilding resilience is a lifelong practice. Be patient with yourself. Each challenge you face is an opportunity to strengthen your resilience muscles.\n\nRemember: You are stronger than you think, and you don't have to face life's challenges alone.",
                'author' => 'Dr. Sarah Mitchell',
                'published_at' => now()->subDays(10),
            ],
            [
                'title' => 'The Healing Power of Connection and Community',
                'excerpt' => 'Human connection is essential for mental health. Learn why relationships matter and how to cultivate meaningful connections in your life.',
                'body' => "In an increasingly digital world, genuine human connection can feel rare. Yet our need for belonging and community is as fundamental as our need for food and shelter. Connection isn't just nice to have—it's essential for mental wellness.\n\nWhy Connection Matters\nResearch consistently shows that strong social connections:\n- Reduce symptoms of anxiety and depression\n- Increase longevity\n- Boost immune function\n- Enhance overall life satisfaction\n- Provide support during difficult times\n\nConversely, loneliness can be as harmful to health as smoking 15 cigarettes a day.\n\nThe Quality Over Quantity Principle\nIt's not about having hundreds of friends or followers. What matters is having a few meaningful relationships where you feel seen, heard, and valued.\n\nBuilding Meaningful Connections\n\nBe Vulnerable\nAuthentic connection requires vulnerability. Share your true thoughts and feelings, not just the highlight reel.\n\nPractice Active Listening\nPut away distractions and truly listen when others speak. Ask questions and show genuine interest in their experiences.\n\nShow Up Consistently\nRelationships require nurturing. Regular check-ins, even brief ones, keep connections strong.\n\nFind Your Community\nJoin groups based on shared interests—book clubs, sports teams, volunteer organizations, or hobby groups. Shared activities provide natural opportunities for connection.\n\nOvercoming Connection Barriers\n\nFear of Rejection\nRemember, everyone fears rejection. Taking the first step to reach out is brave, and most people appreciate the effort.\n\nSocial Anxiety\nStart small. Practice connection in low-pressure situations. Even brief positive interactions build confidence.\n\nPast Hurt\nWhile past relationship wounds can make connection scary, not all people will hurt you. Consider therapy to work through trust issues.\n\nDigital Connection\nWhile online communities have value, prioritize face-to-face interaction when possible. The quality of in-person connection can't be fully replicated digitally.\n\nNurturing Existing Relationships\n- Express appreciation regularly\n- Make time for the people who matter\n- Be there during tough times\n- Celebrate successes together\n- Forgive imperfections\n\nRemember: You Belong\nEveryone deserves connection and community. Your presence matters, and there are people who will value and appreciate the real you.\n\nIf you're feeling isolated, take one small step today—send a text, make a call, or join a group. Connection is waiting for you.",
                'author' => 'Emma Thompson',
                'published_at' => now()->subDays(14),
            ],
        ];

        foreach ($posts as $postData) {
            Post::create([
                'title' => $postData['title'],
                'slug' => Str::slug($postData['title']),
                'excerpt' => $postData['excerpt'],
                'body' => $postData['body'],
                'author' => $postData['author'],
                'published_at' => $postData['published_at'],
            ]);
        }
    }
}
