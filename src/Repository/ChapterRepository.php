<?php

namespace App\Repository;

use App\Entity\Chapter;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Chapter>
 */
class ChapterRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Chapter::class);
    }
 
    //    /**
    //     * @return Chapter[] Returns an array of Chapter objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('s')
    //            ->andWhere('s.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('s.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Chapter
    //    {
    //        return $this->createQueryBuilder('s')
    //            ->andWhere('s.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
    // src/Repository/ChapterRepository.php
public function findNextChapter(Chapter $currentChapter): ?Chapter
{
    return $this->createQueryBuilder('c')
        ->where('c.story = :story')
        ->andWhere('c.tag > :currentTag') // Get the next chapter by tag
        ->setParameter('story', $currentChapter->getStory())
        ->setParameter('currentTag', $currentChapter->getTag())
        ->orderBy('c.tag', 'ASC') // Order by ascending tag
        ->setMaxResults(1) // Get only the next one
        ->getQuery()
        ->getOneOrNullResult();
}

}
