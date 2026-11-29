#!/bin/bash
set -e
TARGET=it490-001@100.99.140.21 


NAME=$1
VERSION=$2

FILE=$HOME/bundles/$NAME-$VERSION.tgz

if [ ! -f $FILE ]; then
	echo "file does not exist"
	exit 1
fi



scp $FILE $TARGET:/tmp 
ssh $TARGET "mkdir -p ~/qa_test && tar -xzf /tmp/$NAME-$VERSION.tgz -C ~/qa_test"

echo "installed bundle: $NAME-v$VERSION to qa"
