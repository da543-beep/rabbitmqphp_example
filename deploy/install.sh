#!/bin/bash
set -e
 
NAME=$1
VERSION=$2
TARGET=$3

if [ -z "$TARGET" ]; then
	echo "no target ip given"
	exit 1
fi

FILE=$HOME/bundles/$NAME-$VERSION.tgz

if [ ! -f $FILE ]; then
	echo "file does not exist"
	exit 1
fi



scp $FILE $TARGET:/tmp 
#ssh $TARGET "mkdir -p ~/qa_test && tar -xzf /tmp/$NAME-$VERSION.tgz -C ~/qa_test"
php send_install.php "$TARGET" "$NAME" "$VERSION"

echo "installed bundle: $NAME-v$VERSION to qa on $TARGET"
